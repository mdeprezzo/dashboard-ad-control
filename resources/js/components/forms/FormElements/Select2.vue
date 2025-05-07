<template>
  <div ref="wrapperRef" class="relative z-20 w-full">
    <input
      type="text"
      v-model="search"
      @focus="handleFocus"
      @input="handleSearchInput"
      class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10"
      placeholder="Cerca..."
    />

    <ul
      v-if="isOpen"
      ref="dropdownRef"
      @scroll.passive="handleScroll"
      class="absolute z-40 bg-white border w-full max-h-60 overflow-y-auto shadow-md rounded-b-md"
    >
      <li
        v-for="option in optionsList"
        :key="option.value"
        @click="selectOption(option)"
        class="p-2 hover:bg-gray-100 cursor-pointer"
        :class="{'bg-gray-100': modelValue?.value == option.value}"
      >
        {{ option.label }}
      </li>
      <li v-if="loading" class="p-2 text-gray-400">Caricamento...</li>
      <li v-if="!loading && optionsList.length === 0" class="p-2 text-gray-400">Nessun risultato</li>
    </ul>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  modelValue: [String, Number, Object],
  options: {
    type: [Array, Function], // può essere un array o una funzione
    required: true
  },
  itemValue: {
    type: String,
    default: 'value'
  },
  itemText: {
    type: String,
    default: 'text'
  }
})

const emit = defineEmits(['update:modelValue'])

const search = ref('')
const isOpen = ref(false)
const loading = ref(false)
const optionsList = ref([]) // Inizializzato come array vuoto
const page = ref(1)
const hasMore = ref(true)

const wrapperRef = ref(null)
const dropdownRef = ref(null)

async function fetchOptions(reset = false, overrideSearch = null) {
  if (loading.value || (!hasMore.value && !reset)) return
  loading.value = true

  try {
    let result
    const query = overrideSearch !== null ? overrideSearch : search.value

    if (Array.isArray(props.options)) {
      result = {
        data: props.options.filter(opt =>
          opt.label.toLowerCase().includes(query.toLowerCase())
        ),
      }
    } else if (typeof props.options === 'function') {
      result = await props.options(query, page.value)
    }

    if (reset) {
      optionsList.value = result.data
    } else {
      optionsList.value.push(...result.data)
    }

    page.value = result.current_page + 1
    hasMore.value = result.last_page ? page.value <= result.last_page : false
  } catch (e) {
    console.error('Errore fetchOptions:', e)
  } finally {
    loading.value = false
  }
}

function handleSearchInput() {
  page.value = 1
  hasMore.value = true
  fetchOptions(true)
}

function handleFocus() {
  isOpen.value = true
  page.value = 1
  hasMore.value = true
  fetchOptions(true, '') // <-- forza la query vuota
}

function selectOption(option) {
  emit('update:modelValue', option[props.itemValue])
  search.value = option[props.itemText]
  isOpen.value = false
}

function handleClickOutside(event) {
  if (wrapperRef.value && !wrapperRef.value.contains(event.target)) {
    isOpen.value = false
  }
}

function handleScroll() {
  const el = dropdownRef.value
  if (!el || loading.value || !hasMore.value) return

  const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 10
  if (nearBottom) fetchOptions()
}

onMounted(() => {
  document.addEventListener('mousedown', handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleClickOutside)
})

// Se il modelValue cambia dall'esterno
watch(() => props.modelValue, (val) => {
  if (val && val.label) {
    search.value = val.label
  }
}, { immediate: true })
</script>
