/**
 * API Functions untuk komunikasi dengan backend
 */

const API_BASE = 'api';

// Helper function untuk fetch API
async function apiCall(endpoint, method = 'GET', data = null) {
  const options = {
    method: method,
    headers: {
      'Content-Type': 'application/json',
    }
  };

  if (data && (method === 'POST' || method === 'PUT' || method === 'DELETE')) {
    options.body = JSON.stringify(data);
  }

  try {
    const response = await fetch(`${API_BASE}/${endpoint}`, options);
    const result = await response.json();
    
    if (!result.success) {
      throw new Error(result.message || 'Terjadi kesalahan');
    }
    
    return result;
  } catch (error) {
    console.error('API Error:', error);
    throw error;
  }
}

// ==========================
// API FASILITAS
// ==========================
async function loadFasilitas() {
  try {
    const result = await apiCall('fasilitas.php', 'GET');
    return result.data || [];
  } catch (error) {
    console.error('Gagal memuat fasilitas:', error);
    return [];
  }
}

async function saveFasilitas(data) {
  try {
    const result = await apiCall('fasilitas.php', 'POST', {
      nama: data.name,
      kategori: data.category,
      latitude: data.coords[0],
      longitude: data.coords[1],
      deskripsi: data.description || ''
    });
    return result.data.id;
  } catch (error) {
    alert('Gagal menyimpan fasilitas: ' + error.message);
    throw error;
  }
}

async function updateFasilitas(id, data) {
  try {
    await apiCall('fasilitas.php', 'PUT', {
      id: id,
      nama: data.name,
      kategori: data.category,
      latitude: data.coords[0],
      longitude: data.coords[1],
      deskripsi: data.description || ''
    });
  } catch (error) {
    alert('Gagal mengupdate fasilitas: ' + error.message);
    throw error;
  }
}

async function deleteFasilitas(id) {
  try {
    await apiCall('fasilitas.php', 'DELETE', { id: id });
  } catch (error) {
    alert('Gagal menghapus fasilitas: ' + error.message);
    throw error;
  }
}

// ==========================
// API INFRASTRUKTUR
// ==========================
async function loadInfrastruktur() {
  try {
    const result = await apiCall('infrastruktur.php', 'GET');
    return result.data || [];
  } catch (error) {
    console.error('Gagal memuat infrastruktur:', error);
    return [];
  }
}

async function saveInfrastruktur(data) {
  try {
    const result = await apiCall('infrastruktur.php', 'POST', {
      nama: data.name,
      jenis: data.type,
      warna: data.color,
      koordinat: data.coords
    });
    return result.data.id;
  } catch (error) {
    alert('Gagal menyimpan infrastruktur: ' + error.message);
    throw error;
  }
}

async function updateInfrastruktur(id, data) {
  try {
    await apiCall('infrastruktur.php', 'PUT', {
      id: id,
      nama: data.name,
      jenis: data.type,
      warna: data.color,
      koordinat: data.coords
    });
  } catch (error) {
    alert('Gagal mengupdate infrastruktur: ' + error.message);
    throw error;
  }
}

async function deleteInfrastruktur(id) {
  try {
    await apiCall('infrastruktur.php', 'DELETE', { id: id });
  } catch (error) {
    alert('Gagal menghapus infrastruktur: ' + error.message);
    throw error;
  }
}

// ==========================
// API LAHAN
// ==========================
async function loadLahan() {
  try {
    const result = await apiCall('lahan.php', 'GET');
    return result.data || [];
  } catch (error) {
    console.error('Gagal memuat lahan:', error);
    return [];
  }
}

async function saveLahan(data) {
  try {
    const result = await apiCall('lahan.php', 'POST', {
      nama: data.name,
      jenis: data.type,
      warna: data.color,
      koordinat: data.coords
    });
    return result.data.id;
  } catch (error) {
    alert('Gagal menyimpan lahan: ' + error.message);
    throw error;
  }
}

async function updateLahan(id, data) {
  try {
    await apiCall('lahan.php', 'PUT', {
      id: id,
      nama: data.name,
      jenis: data.type,
      warna: data.color,
      koordinat: data.coords
    });
  } catch (error) {
    alert('Gagal mengupdate lahan: ' + error.message);
    throw error;
  }
}

async function deleteLahan(id) {
  try {
    await apiCall('lahan.php', 'DELETE', { id: id });
  } catch (error) {
    alert('Gagal menghapus lahan: ' + error.message);
    throw error;
  }
}

