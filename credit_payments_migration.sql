-- SSHMS PRO V4: Credit Sales / Partial Payments / Invoice Attachments
-- Run this once against the existing `sshms` database.

ALTER TABLE sales
    ADD COLUMN IF NOT EXISTS due_date DATE NULL AFTER sale_date,
    ADD COLUMN IF NOT EXISTS invoice_attachment VARCHAR(255) NULL AFTER notes,
    ADD COLUMN IF NOT EXISTS payment_status ENUM('UNPAID','PARTIALLY_PAID','PAID','OVERDUE') NOT NULL DEFAULT 'UNPAID' AFTER invoice_attachment;

CREATE TABLE IF NOT EXISTS sale_payments (
    id INT(11) NOT NULL AUTO_INCREMENT,
    sale_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    amount DECIMAL(12,2) NOT NULL,
    payment_method ENUM('Cash','MoMo','Bank') NOT NULL DEFAULT 'Cash',
    reference VARCHAR(100) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sale_payments_sale_id (sale_id),
    KEY idx_sale_payments_user_id (user_id),
    CONSTRAINT fk_sale_payments_sale
        FOREIGN KEY (sale_id) REFERENCES sales(id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_sale_payments_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Existing sales predate the payment ledger. Treat them as fully paid rather
-- than inventing historical installment amounts.
INSERT INTO sale_payments
    (sale_id, user_id, payment_date, amount, payment_method, reference, notes)
SELECT
    s.id, s.user_id, s.created_at, s.total_amount, s.payment_method,
    CONCAT('LEGACY-', s.sale_no), 'Opening balance migrated as fully paid'
FROM sales s
LEFT JOIN sale_payments sp ON sp.sale_id = s.id
WHERE sp.id IS NULL AND s.total_amount > 0;

UPDATE sales s
LEFT JOIN (
    SELECT sale_id, COALESCE(SUM(amount),0) AS paid
    FROM sale_payments
    GROUP BY sale_id
) p ON p.sale_id = s.id
SET s.payment_status = CASE
    WHEN COALESCE(p.paid,0) >= s.total_amount THEN 'PAID'
    WHEN COALESCE(p.paid,0) > 0 THEN 'PARTIALLY_PAID'
    WHEN s.due_date IS NOT NULL AND s.due_date < CURDATE() THEN 'OVERDUE'
    ELSE 'UNPAID'
END;
