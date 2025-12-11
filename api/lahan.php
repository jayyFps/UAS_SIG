<?php
/**
 * API Endpoint untuk CRUD Lahan
 */

require_once '../config/database.php';

$method = getHttpMethod();
$conn = getDBConnection();

switch ($method) {
    case 'GET':
        // GET: Ambil semua lahan atau satu lahan berdasarkan ID
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
        
        if ($id) {
            // Ambil satu lahan
            $stmt = $conn->prepare("SELECT id, nama, jenis, warna, koordinat, created_at, updated_at FROM lahan WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                $row['koordinat'] = json_decode($row['koordinat'], true);
                sendJSONResponse(true, 'Data berhasil diambil', $row);
            } else {
                sendJSONResponse(false, 'Lahan tidak ditemukan', null, 404);
            }
            $stmt->close();
        } else {
            // Ambil semua lahan
            $result = $conn->query("SELECT id, nama, jenis, warna, koordinat, created_at, updated_at FROM lahan ORDER BY id DESC");
            $lahan = [];
            
            while ($row = $result->fetch_assoc()) {
                $lahan[] = [
                    'id' => intval($row['id']),
                    'name' => $row['nama'],
                    'type' => $row['jenis'],
                    'color' => $row['warna'],
                    'coords' => json_decode($row['koordinat'], true)
                ];
            }
            
            sendJSONResponse(true, 'Data berhasil diambil', $lahan);
        }
        break;
        
    case 'POST':
        // POST: Tambah lahan baru
        $data = getRequestBody();
        
        if (!isset($data['nama']) || !isset($data['jenis']) || !isset($data['koordinat'])) {
            sendJSONResponse(false, 'Data tidak lengkap. Diperlukan: nama, jenis, koordinat', null, 400);
        }
        
        $nama = trim($data['nama']);
        $jenis = $data['jenis'];
        $warna = isset($data['warna']) && $data['warna'] !== 'auto' ? $data['warna'] : null;
        $koordinat = json_encode($data['koordinat'], JSON_UNESCAPED_UNICODE);
        
        $stmt = $conn->prepare("INSERT INTO lahan (nama, jenis, warna, koordinat) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $jenis, $warna, $koordinat);
        
        if ($stmt->execute()) {
            $newId = $conn->insert_id;
            sendJSONResponse(true, 'Lahan berhasil ditambahkan', ['id' => $newId], 201);
        } else {
            sendJSONResponse(false, 'Gagal menambahkan lahan: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        break;
        
    case 'PUT':
        // PUT: Update lahan
        $data = getRequestBody();
        
        if (!isset($data['id']) || !isset($data['nama']) || !isset($data['jenis']) || !isset($data['koordinat'])) {
            sendJSONResponse(false, 'Data tidak lengkap. Diperlukan: id, nama, jenis, koordinat', null, 400);
        }
        
        $id = intval($data['id']);
        $nama = trim($data['nama']);
        $jenis = $data['jenis'];
        $warna = isset($data['warna']) && $data['warna'] !== 'auto' ? $data['warna'] : null;
        $koordinat = json_encode($data['koordinat'], JSON_UNESCAPED_UNICODE);
        
        $stmt = $conn->prepare("UPDATE lahan SET nama = ?, jenis = ?, warna = ?, koordinat = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama, $jenis, $warna, $koordinat, $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJSONResponse(true, 'Lahan berhasil diupdate', ['id' => $id]);
            } else {
                sendJSONResponse(false, 'Lahan tidak ditemukan', null, 404);
            }
        } else {
            sendJSONResponse(false, 'Gagal mengupdate lahan: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        break;
        
    case 'DELETE':
        // DELETE: Hapus lahan
        $data = getRequestBody();
        
        if (!isset($data['id'])) {
            sendJSONResponse(false, 'ID tidak ditemukan', null, 400);
        }
        
        $id = intval($data['id']);
        $stmt = $conn->prepare("DELETE FROM lahan WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJSONResponse(true, 'Lahan berhasil dihapus');
            } else {
                sendJSONResponse(false, 'Lahan tidak ditemukan', null, 404);
            }
        } else {
            sendJSONResponse(false, 'Gagal menghapus lahan: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        break;
        
    default:
        sendJSONResponse(false, 'Method tidak diizinkan', null, 405);
        break;
}

$conn->close();

