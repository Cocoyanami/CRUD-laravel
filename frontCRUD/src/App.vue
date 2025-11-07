<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios'; 


const API_URL = "http://127.0.0.1:8000/api/grupos";
const data = ref([]);
const search = ref("");
const modalOpen = ref(false);
const confirmDelete = ref(null); 
const selectedIndex = ref(null); 
const form = ref({ clave: "", descripcion: "", tipo: "", estatus: "ACTIVO" });

const tipos = ["NO APLICA", "TCAR", "PL"]; 


const fetchData = async () => {
  try {
    const res = await axios.get(API_URL);
    data.value = res.data;
  } catch (err) {
    console.error("Error al cargar datos:", err);
  }
};


onMounted(fetchData);
const openModal = (index = null) => {
  selectedIndex.value = index;
  if (index !== null) {
    form.value = structuredClone(data.value[index]);
  } else {
    form.value = { clave: "", descripcion: "", tipo: "", estatus: "ACTIVO" };
  }
  modalOpen.value = true;
};

const save = async () => {
  try {
    if (selectedIndex.value !== null) {
      const id = data.value[selectedIndex.value].id;
      await axios.put(`${API_URL}/${id}`, form.value);
    } else {
      await axios.post(API_URL, form.value);
    }
    modalOpen.value = false;
    fetchData(); 
  } catch (err) {
    console.error("Error al guardar:", err);
  }
};


const remove = async () => {
  const id = data.value[confirmDelete.value]?.id;
  if (id) {
    try {
      await axios.delete(`${API_URL}/${id}`);
      confirmDelete.value = null;
      fetchData();
    } catch (err) {
      console.error("Error al borrar:", err);
    }
  }
};

const filtered = computed(() => {
  if (!search.value) return data.value;

  const s = search.value.toLowerCase();
  return data.value.filter(d =>
    d.descripcion.toLowerCase().includes(s) ||
    d.clave.toLowerCase().includes(s)
  );
});

// --- Funciones de Utilidad ---
const formatDate = (dateString) => {
  if (!dateString) return "";
  return new Date(dateString).toLocaleString();
};

</script>

<template>
  <div class="app-container">
    
    <div class="header">
      <h1>Grupos de Línea</h1>
      <input
        placeholder="Buscar por clave o descripción"
        v-model="search"
        class="search-input"
      />
    </div>

    <div class="actions">
      <button class="btn primary" @click="openModal()">Nuevo</button>
      <button class="btn secondary" @click="openModal(selectedIndex)" :disabled="selectedIndex === null">Editar</button>
      <button class="btn danger" @click="confirmDelete = selectedIndex" :disabled="selectedIndex === null">Eliminar</button>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Clave</th>
          <th>Descripción</th>
          <th>Tipo</th>
          <th>Estatus</th>
          <th>Creado</th>
          <th>Modificado</th>
        </tr>
      </thead>
      <tbody>
        <tr 
          v-for="(item, i) in filtered" 
          :key="item.id" 
          :class="{ 'selected-row': selectedIndex === i }"
          @click="selectedIndex = i"
        >
          <td>{{ i + 1 }}</td>
          <td>{{ item.clave }}</td>
          <td>{{ item.descripcion }}</td>
          <td>{{ item.tipo }}</td>
          <td>{{ item.estatus }}</td>
          <td>{{ formatDate(item.created_at) }}</td> <td>{{ formatDate(item.updated_at) }}</td>
        </tr>
      </tbody>
    </table>

    <div v-if="modalOpen" class="dialog-overlay">
      <div class="modal-container">
        <div class="modal">
          <h2 class="dialog-title">{{ selectedIndex !== null ? "Edición" : "Nuevo" }}</h2>
          <div class="form">
            <input v-model="form.clave" placeholder="Clave" />
            <input v-model="form.descripcion" placeholder="Descripción" />
            <select v-model="form.tipo">
              <option value="">-- Tipo --</option>
              <option v-for="t in tipos" :key="t" :value="t">{{ t }}</option>
            </select>
            <input v-model="form.estatus" placeholder="Estatus" />
            
            <div class="form-actions">
              <button @click="save" class="btn primary">Guardar</button>
              <button @click="modalOpen = false" class="btn secondary">Cancelar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="confirmDelete !== null" class="dialog-overlay">
      <div class="modal-container">
        <div class="modal confirm">
          <h2 class="dialog-title">¿Está seguro de eliminar la clave: {{ data[confirmDelete]?.clave }}?</h2>
          <div class="form-actions center">
            <button @click="remove" class="btn danger">Sí</button>
            <button @click="confirmDelete = null" class="btn secondary">No</button>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<style>
/* Estos son los estilos que probablemente tenías en tu App.css */
body {
  font-family: Arial, sans-serif;
  background: #f4f7f6;
  color: #333;
}
.app-container {
  max-width: 1000px;
  margin: 20px auto;
  padding: 20px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.search-input {
  padding: 8px 12px;
  border-radius: 4px;
  border: 1px solid #ccc;
  width: 250px;
}
.actions {
  margin-bottom: 20px;
}
.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: bold;
  margin-right: 10px;
}
.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.btn.primary { background: #007bff; color: white; }
.btn.secondary { background: #6c757d; color: white; }
.btn.danger { background: #dc3545; color: white; }

.data-table {
  width: 100%;
  border-collapse: collapse;
}
.data-table th, .data-table td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}
.data-table thead {
  background: #f0f0f0;
}
.data-table tbody tr:hover {
  background: #f5f5f5;
}
.selected-row {
  background: #cce5ff !important;
  font-weight: bold;
}

/* Estilos de Modal (similares a HeadlessUI) */
.dialog-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
}
.modal {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  min-width: 400px;
}
.dialog-title {
  margin-top: 0;
}
.form input, .form select {
  width: 100%;
  padding: 8px;
  margin-bottom: 10px;
  box-sizing: border-box; /* Importante */
  border: 1px solid #ccc;
  border-radius: 4px;
}
.form-actions {
  margin-top: 20px;
  display: flex;
  justify-content: flex-end;
}
.form-actions.center {
  justify-content: center;
}
</style>