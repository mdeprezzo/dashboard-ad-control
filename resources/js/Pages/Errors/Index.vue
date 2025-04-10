<template>
  <Error500 v-if="status === 500" />
  <Error503 v-else-if="status === 503" />
  <Error404 v-else-if="status === 404" />
  <ErrorGeneral v-else :status="status" />
</template>

<script setup>
import Error500 from './Partials/500.vue'
import Error503 from './Partials/503.vue'
import Error404 from './Partials/404.vue'
import ErrorGeneral from './Partials/General.vue'

defineProps({
  status: {
    type: Number,
    required: true
  }
})
</script>