<template>
  <div class="h-screen grid place.items.center">
    <div>
      <h2>Errore {{ status }}</h2>
    </div>
  </div>
</template>

<script setup>
defineProps({
  status: {
    type: Number,
    required: true
  }
})
</script>
