-- SSHMS PRO V4 - Product Images
-- Run this once in the existing `sshms` database.
-- This does NOT delete or change existing products.

ALTER TABLE products
    ADD COLUMN IF NOT EXISTS image VARCHAR(255) NULL AFTER status;
