<?php
/**
 * API Endpoint untuk CRUD Fasilitas
 */

require_once '../config/database.php';

$method = getHttpMethod();
$conn = getDBConnection();

switch ($method) {
    case 'GET':
        // GET: Ambil semua fasilitas atau satu fasilitas berdasarkan ID
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;
        
        if ($id) {
            // Ambil satu fasilitas
            $stmt = $conn->prepare("SELECT id, nama, kategori, latitude, longitude, deskripsi, created_at, updated_at FROM fasilitas WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                sendJSONResponse(true, 'Data berhasil diambil', $row);
            } else {
                sendJSONResponse(false, 'Fasilitas tidak ditemukan', null, 404);
            }
            $stmt->close();
        } else {
            // Ambil semua fasilitas
            $result = $conn->query("SELECT id, nama, kategori, latitude, longitude, deskripsi, created_at, updated_at FROM fasilitas ORDER BY id DESC");
            $fasilitas = [];
            
            while ($row = $result->fetch_assoc()) {
                $fasilitas[] = [
                    'id' => intval($row['id']),
                    'name' => $row['nama'],
                    'category' => $row['kategori'],
                    'coords' => [floatval($row['latitude']), floatval($row['longitude'])],
                    'description' => $row['deskripsi']
                ];
            }
            
            sendJSONResponse(true, 'Data berhasil diambil', $fasilitas);
        }
        break;
        
    case 'POST':
        // POST: Tambah fasilitas baru
        $data = getRequestBody();
        
        if (!isset($data['nama']) || !isset($data['kategori']) || !isset($data['latitude']) || !isset($data['longitude'])) {
            sendJSONResponse(false, 'Data tidak lengkap. Diperlukan: nama, kategori, latitude, longitude', null, 400);
        }
        
        $nama = trim($data['nama']);
        $kategori = $data['kategori'];
        $latitude = floatval($data['latitude']);
        $longitude = floatval($data['longitude']);
        $deskripsi = isset($data['deskripsi']) ? trim($data['deskripsi']) : '';
        
        $stmt = $conn->prepare("INSERT INTO fasilitas (nama, kategori, latitude, longitude, deskripsi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdds", $nama, $kategori, $latitude, $longitude, $deskripsi);
        
        if ($stmt->execute()) {
            $newId = $conn->insert_id;
            sendJSONResponse(true, 'Fasilitas berhasil ditambahkan', ['id' => $newId], 201);
        } else {
            sendJSONResponse(false, 'Gagal menambahkan fasilitas: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        break;
        
    case 'PUT':
        // PUT: Update fasilitas
        $data = getRequestBody();
        
        if (!isset($data['id']) || !isset($data['nama']) || !isset($data['kategori']) || !isset($data['latitude']) || !isset($data['longitude'])) {
            sendJSONResponse(false, 'Data tidak lengkap. Diperlukan: id, nama, kategori, latitude, longitude', null, 400);
        }
        
        $id = intval($data['id']);
        $nama = trim($data['nama']);
        $kategori = $data['kategori'];
        $latitude = floatval($data['latitude']);
        $longitude = floatval($data['longitude']);
        $deskripsi = isset($data['deskripsi']) ? trim($data['deskripsi']) : '';
        
        $stmt = $conn->prepare("UPDATE fasilitas SET nama = ?, kategori = ?, latitude = ?, longitude = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param("ssddsi", $nama, $kategori, $latitude, $longitude, $deskripsi, $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJSONResponse(true, 'Fasilitas berhasil diupdate', ['id' => $id]);
            } else {
                sendJSONResponse(false, 'Fasilitas tidak ditemukan', null, 404);
            }
        } else {
            sendJSONResponse(false, 'Gagal mengupdate fasilitas: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        break;
        
    case 'DELETE':
        // DELETE: Hapus fasilitas
        $data = getRequestBody();
        
        if (!isset($data['id'])) {
            sendJSONResponse(false, 'ID tidak ditemukan', null, 400);
        }
        
        $id = intval($data['id']);
        $stmt = $conn->prepare("DELETE FROM fasilitas WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                sendJSONResponse(true, 'Fasilitas berhasil dihapus');
            } else {
                sendJSONResponse(false, 'Fasilitas tidak ditemukan', null, 404);
            }
        } else {
            sendJSONResponse(false, 'Gagal menghapus fasilitas: ' . $stmt->error, null, 500);
        }
        $stmt->close();
        break;
        
    default:
        sendJSONResponse(false, 'Method tidak diizinkan', null, 405);
        break;
}

$conn->close();

