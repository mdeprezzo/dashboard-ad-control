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

        <form class="">
          <h4 class="mb-6 text-lg font-medium text-gray-800">
            {{ t('pages.dashboard.buttons.import') }}
          </h4>

          <div class="space-y-4">
            <p class="text-sm text-gray-800">
              {{ t('pages.dashboard.description') }}
            </p>          

            <div>
              <FileInput hideLabel @selected="setSelectedFile" />
              <progress v-if="form.progress" :value="form.progress.percentage" max="100">
                {{ form.progress.percentage }}%
              </progress>          
            </div>
          </div>

          <div class="flex items-center justify-end w-full gap-3 mt-6">
            <Button
              @click="close"
              variant="outline"
              :disabled="form.processing"
            >
              {{ t('pages.dashboard.buttons.close') }}
            </Button>
            <Button :disabled="!form.file || form.processing" @click="save">{{ t('pages.dashboard.buttons.start') }}</Button>
          </div>          
        </form>        
      </div>
    </template>
  </Modal>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n'

import Modal from '@/components/ui/Modal.vue'
import FileInput from '@/components/forms/FormElements/FileInput.vue';
import Button from '@/components/ui/Button.vue';

const { t } = useI18n()

const props = defineProps({
  show: Boolean
})
const emit = defineEmits(['close']);

const close = () => {
  emit('close')
}

const form = useForm({
  file: null
})

const setSelectedFile = (file) => {
  form.file = file
}

const save = () => {
  form.post(route('report.import'), {
    onFinish: () => close()
  })
}
</script>