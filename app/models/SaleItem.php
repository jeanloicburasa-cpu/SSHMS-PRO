<?php

class SaleItem extends Model
{


    // ==========================
    // CREATE SALE ITEM
    // ==========================
    public function create($data)
    {

        $sql = "

            INSERT INTO sale_items

            (

                sale_id,

                product_id,

                quantity,

                selling_price,

                total

            )


            VALUES

            (

                :sale_id,

                :product_id,

                :quantity,

                :selling_price,

                :total

            )

        ";


        $stmt = $this->db->prepare($sql);


        return $stmt->execute($data);

    }





    // ==========================
    // GET ITEMS BY SALE
    // ==========================
    public function getItems($saleId)
    {


        $sql = "

            SELECT


                sale_items.*,


                products.product_name,


                products.unit



            FROM sale_items



            LEFT JOIN products


            ON products.id = sale_items.product_id



            WHERE sale_items.sale_id = ?



            ORDER BY sale_items.id ASC

        ";



        $stmt = $this->db->prepare($sql);



        $stmt->execute([$saleId]);



        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }





    // ==========================
    // DELETE ALL ITEMS OF SALE
    // ==========================
    public function deleteBySale($saleId)
    {


        $stmt = $this->db->prepare("

            DELETE FROM sale_items

            WHERE sale_id = ?

        ");



        return $stmt->execute([$saleId]);

    }





    // ==========================
    // FIND SINGLE ITEM
    // ==========================
    public function find($id)
    {


        $stmt = $this->db->prepare("

            SELECT *

            FROM sale_items

            WHERE id = ?

        ");



        $stmt->execute([$id]);



        return $stmt->fetch(PDO::FETCH_ASSOC);

    }





    // ==========================
    // COUNT ITEMS
    // ==========================
    public function count()
    {


        $stmt = $this->db->query("

            SELECT COUNT(*)

            FROM sale_items

        ");



        return $stmt->fetchColumn();

    }


}