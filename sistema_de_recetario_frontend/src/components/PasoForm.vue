<template>
  <div class="p-4 max-w-xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">Agregar Pasos a Receta</h2>

    <form @submit.prevent="guardarPasos">
      <div v-for="(paso, index) in pasos" :key="index" class="mb-4 border p-3 rounded shadow">
        <label class="block font-medium">Descripción:</label>
        <input type="text" v-model="paso.descripcion" class="w-full border p-2" required />

        <label class="block font-medium mt-2">Imagen:</label>
        <input type="file" @change="handleFile($event, index)" />
      </div>

      <button type="button" class="bg-blue-500 text-white px-4 py-2 rounded" @click="agregarPaso">+ Paso</button>

      <div class="mt-6">
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded">Guardar</button>
      </div>
    </form>
  </div>
</template>

<script>
import api from '../services/axios'

export default {
  data() {
    return {
      pasos: [{ descripcion: '', imagen: null }],
      idReceta: 1, // Reemplaza con el ID real que quieras
    };
  },
  methods: {
    agregarPaso() {
      this.pasos.push({ descripcion: '', imagen: null });
    },
    handleFile(event, index) {
      this.pasos[index].imagen = event.target.files[0];
    },
    async guardarPasos() {
      const formData = new FormData();
      formData.append('id_receta', this.idReceta);

      this.pasos.forEach((paso, index) => {
        formData.append(`pasos.${index}.descripcion`, paso.descripcion);
        if (paso.imagen) {
          formData.append(`pasos.${index}.imagen`, paso.imagen);
        }
      });

      try {
        await axios.post('http://localhost:8000/api/receta-pasos', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        });
        alert('✅ Pasos guardados correctamente');
        this.pasos = [{ descripcion: '', imagen: null }];
      } catch (error) {
        console.error(error);
        alert('❌ Error al guardar los pasos');
      }
    },
  },
};
</script>

<style scoped>
input[type="text"] {
  border-radius: 4px;
  border: 1px solid #ccc;
}
</style>
