<?php
if (!isset($_SESSION)) session_start();
require_once $_SESSION["dir_root"] . "/module/DBConnection.php";

class CRUDSales
{
    private $db;

    public function __construct()
    {
        $this->db = (new DBConnection())->getConnection();
    }

    public function save($salesDate, $customerId, $salesOrder, $items)
    {
        try {
            $salesDate = $this->formatDate($salesDate);
            if (!$salesDate) {
                throw new Exception("Format tanggal tidak sesuai: $salesDate");
            }

            $this->db->beginTransaction();
            $salesOrder = $this->generateSalesOrder();
            $stmtHeader = $this->db->prepare("INSERT INTO sales_header (sales_order, sales_date, customer_id) VALUES (:sales_order, :sales_date, :customer_id)");
            $stmtHeader->execute([
                ":sales_order" => $salesOrder,
                ":sales_date" => $salesDate,
                ":customer_id" => $customerId
            ]);
            $salesId = $this->db->lastInsertId();

            $stmtDetail = $this->db->prepare("INSERT INTO sales_detail (sales_id, product_id, sales_qty, sales_uom, sales_price) VALUES (:sales_id, :product_id, :sales_qty, :sales_uom, :sales_price)");

            foreach ($items as $item) {
                $stmtDetail->execute([
                    ":sales_id" => $salesId,
                    ":product_id" => (int) $item["productId"],
                    ":sales_qty" => (float) $item["salesQty"],
                    ":sales_uom" => (int) $item["uomId"],
                    ":sales_price" => (float) $item["salesPrice"]
                ]);
            };

            $this->db->commit();
            return [
                "status" => "ok",
                "message" => "Transaksi penjualan berhasil.",
                "data" => [
                    "salesDate" => $salesDate,
                    "totalItems" => count($items),
                    "sales_order" => $salesOrder,
                    "sales_id" => $salesId
                ]
            ];
        } catch (PDOException $e) {
            $this->db->rollBack();
            return [
                "status" => "error",
                "message" => "Gagal menyimpan data: " . $e->getMessage()
            ];
        }
    }

    private function formatDate($datestr)
    {
        if (empty($datestr)) return null;

        // Parsing format dd-mm-yyyy ke yyyy-mm-dd
        $parts = explode("-", $datestr);
        if (count($parts) === 3) {
            [$day, $month, $year] = $parts;
            if (checkdate((int)$month, (int)$day, (int)$year)) {
                return "$year-$month-$day";
            }
        }

        return null; // jika format tidak valid
    }


    private function generateSalesOrder() {
        // Format: TAQS-YYMMDD-0001
        $prefix = "TAQS";
        $today = date("Y-m-d");
        $shortDate = date("dmy"); // 241029

        // Ambil jumlah transaksi pada tanggal ini
        $stmt = $this->db->prepare("SELECT COUNT(*) + 1 AS no_urut FROM sales_header WHERE DATE(sales_date) = ?");
        $stmt->execute([$today]);
        $no_urut = $stmt->fetchColumn();

        // Format jadi 4 digit (0001, 0002, dst)
        $formattedNo = str_pad($no_urut, 4, "0", STR_PAD_LEFT);

        // Hasil akhir seperti TAQS-241029-0001
        return "{$prefix}-{$shortDate}-{$formattedNo}";
    }


    public function getInvoice($salesId) {
        try {
            //ambil header
            $stmtHeader = $this->db->prepare("SELECT h.id, h.sales_order, h.sales_date, c.customer_name FROM sales_header h JOIN customer c on h.customer_id = c.id WHERE h.id = :id");
            $stmtHeader->execute([":id" => $salesId]);
            $header = $stmtHeader->fetch(PDO::FETCH_ASSOC);

            if (!$header) {
                throw new Exception("Data header penjualan tidak ditemukan untuk ID: $salesId");
            }

            $header["sales_date"] = date("d-m-Y", strtotime($header["sales_date"]));

            //ambil detail
            $stmtDetail = $this->db->prepare("SELECT d.product_id, p.product_name, d.sales_qty, d.sales_price FROM sales_detail d JOIN product p ON d.product_id = p.id WHERE d.sales_id = :id");
            $stmtDetail->execute([":id" => $salesId]);
            $details = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

            $total = array_sum(array_column($details, 'subtotal'));

            return [
                "status" => "ok",
                "header" => $header,
                "details" => $details,
                "total" => $total
            ];
        } catch (Throwable $e) {
            return [
                "status" => "error",
                "message" => "Gagal mengambil Invoice: " . $e->getMessage()
            ];
        }
    }
}
