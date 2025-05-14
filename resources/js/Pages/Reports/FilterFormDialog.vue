<template>
  <Modal 
    fullScreenBackdrop 
    class="fixed inset-0 flex items-center justify-center p-5 overflow-y-auto modal z-99999"
    v-if="show"
  >
    <template #body>
      <div
        class="modal-close-btn fixed inset-0 h-full w-full bg-gray-400/50 backdrop-blur-[32px]"
      ></div>

      <div class="relative w-full max-w-[584px] rounded-3xl bg-white p-6 lg:p-10">
        <!-- close btn -->
        <button
          type="button"
          :disabled="form.processing"
          @click="close"
          class="group absolute right-3 top-3 z-999 flex h-9.5 w-9.5 items-center justify-center rounded-full bg-gray-200 text-gray-500 transition-colors hover:bg-gray-300 hover:text-gray-500 m:right-6 sm:top-6 sm:h-11 sm:w-11"
        >
          <svg
            class="transition-colors fill-current group-hover:text-gray-600 dark:group-hover:text-gray-200"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              fill-rule="evenodd"
              clip-rule="evenodd"
              d="M6.04289 16.5413C5.65237 16.9318 5.65237 17.565 6.04289 17.9555C6.43342 18.346 7.06658 18.346 7.45711 17.9555L11.9987 13.4139L16.5408 17.956C16.9313 18.3466 17.5645 18.3466 17.955 17.956C18.3455 17.5655 18.3455 16.9323 17.955 16.5418L13.4129 11.9997L17.955 7.4576C18.3455 7.06707 18.3455 6.43391 17.955 6.04338C17.5645 5.65286 16.9313 5.65286 16.5408 6.04338L11.9987 10.5855L7.45711 6.0439C7.06658 5.65338 6.43342 5.65338 6.04289 6.0439C5.65237 6.43442 5.65237 7.06759 6.04289 7.45811L10.5845 11.9997L6.04289 16.5413Z"
              fill=""
            />
          </svg>
        </button>

        <h4 class="mb-6 text-lg font-medium text-gray-800">
          {{ t('pages.report.index.modal.filter.title') }}
        </h4>

        <form>
          <div class="-mx-2.5 flex flex-wrap gap-y-5">
            <div class="w-full px-2.5">
              <label class="mb-1.5 block text-sm font-medium text-gray-700">
                {{ t('pages.report.index.modal.filter.category_title') }}
              </label>
              <div class="relative z-20 bg-transparent">
                <select
                  v-model="form.product_detailed_category_model"
                  class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10"
                >
                  <option value="" disabled>Select Option</option>
                  <template v-for="category in filters.categories" :key="category">
                    <option :value="category" class="text-gray-700">
                      {{ category }}
                    </option>
                  </template>
                </select>
              </div>
            </div>
            
            <div class="w-full px-2.5">
              <label class="mb-1.5 block text-sm font-medium text-gray-700">
                {{ t('pages.report.index.modal.filter.year_title') }}
              </label>
              <div class="relative z-20 bg-transparent">
                <select
                  v-model="form.fiscal_year"
                  class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10"
                >
                  <option value="" disabled>Select Option</option>
                  <template v-for="year in filters.years" :key="year">
                    <option :value="year" class="text-gray-700">
                      {{ year }}
                    </option>
                  </template>
                </select>
              </div>
            </div>                 

            <div class="w-full px-2.5">
              <label class="mb-1.5 block text-sm font-medium text-gray-700">
                {{ t('pages.report.index.modal.filter.seller_title') }}
              </label>
              <div class="relative z-40 bg-transparent">
                <Select2Like 
                  v-model="form.seller_id" 
                  :options="loadOptions" 
                  itemValue="value"
                  itemText="label"
                />
              </div>
            </div>      

            <div class="w-full px-2.5">
              <label class="mb-1.5 block text-sm font-medium text-gray-700">
                {{ t('pages.report.index.modal.filter.status_title') }}
              </label>
              <div class="relative z-20 bg-transparent">
                <select
                  v-model="form.status"
                  class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10"
                >
                  <option value="" disabled>Select Option</option>
                  <template v-for="status in filters.statuses" :key="status">
                    <option :value="status" class="text-gray-700">
                      {{ t(`reports.status.${status}`) }}
                    </option>
                  </template>
                </select>
              </div>
            </div>                

          </div>
        </form>

        <div class="flex items-center justify-between w-full gap-3 mt-6">
          <Button
            @click="reset"
            variant="outline"
            :disabled="form.processing"
          >
            {{ t('pages.dashboard.buttons.reset') }}
          </Button>
          <Button :disabled="form.processing" @click="apply">{{ t('pages.dashboard.buttons.confirm') }}</Button>
        </div>        
      </div>
    </template>
  </Modal>
</template>

<script setup>
import axios from 'axios';
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3';
import { omit } from 'lodash'
import { useI18n } from 'vue-i18n'

import Modal from '@/components/ui/Modal.vue'
import Button from '@/components/ui/Button.vue';
import Select2Like from '@/components/forms/FormElements/Select2.vue'

defineExpose({ close, open })
const emit = defineEmits(['close', 'apply']);

const { t } = useI18n()

const show = ref(false)
const form = useForm({
  status: null,
  fiscal_year: null,
  product_detailed_category_model: null,
  seller_id: null,
})
const filters = ref({})

function close() {
  show.value = false
  emit('close')
}

async function open(report) {
  const response = await axios.get(route('reports.get-data', { report: report.id }))

  filters.value = response.data
  show.value = !show.value
}

const apply = () => {
  emit('apply', form.data())
}

const reset = () => {
  form.reset()
  apply()
}

// Simulazione fetch da DB
async function loadOptions(searchTerm) {
  const response = await axios.get(route('sellers.select-items'), {
    params: { searchQuery: searchTerm }
  })
  return {
    ...omit(response.data, 'data'),
    data: response.data.data.map(item => ({
      label: item.name,
      value: item.id
    }))
  }
}
</script>