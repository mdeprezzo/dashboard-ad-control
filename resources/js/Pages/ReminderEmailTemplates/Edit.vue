<template>
  <AdminLayout>
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-semibold text-gray-800" x-text="pageName">{{ pageTitle }}</h2>

      <Breadcrumb :items="breadcrumbItems"/>
    </div>

    <!-- Success State Input -->
    <div class="grid md:grid-cols-12 grid-cols-1 gap-4">
      <div class="md:col-span-9 grid gap-4">
        <ComponentCard>
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">
              Titolo
            </label>
            <div class="relative">
              <input
                type="text"
                v-model="form.title"
                :class="{'!border-error-300 !focus:border-error-300 !focus:ring-error-500/10': form.errors.title}"
                class="transition-all w-full rounded-lg bg-white border border-gray-200 px-4 py-2.5 pr-10 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-gray-300 focus:outline-hidden focus:ring-3 focus:ring-gray-500/10 dark:focus:border-gray-800"
              />

              <template v-if="form.errors.title">
                <span class="absolute right-3.5 top-1/2 -translate-y-1/2">
                  <svg
                    width="16"
                    height="16"
                    viewBox="0 0 16 16"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M2.58325 7.99967C2.58325 5.00813 5.00838 2.58301 7.99992 2.58301C10.9915 2.58301 13.4166 5.00813 13.4166 7.99967C13.4166 10.9912 10.9915 13.4163 7.99992 13.4163C5.00838 13.4163 2.58325 10.9912 2.58325 7.99967ZM7.99992 1.08301C4.17995 1.08301 1.08325 4.17971 1.08325 7.99967C1.08325 11.8196 4.17995 14.9163 7.99992 14.9163C11.8199 14.9163 14.9166 11.8196 14.9166 7.99967C14.9166 4.17971 11.8199 1.08301 7.99992 1.08301ZM7.09932 5.01639C7.09932 5.51345 7.50227 5.91639 7.99932 5.91639H7.99999C8.49705 5.91639 8.89999 5.51345 8.89999 5.01639C8.89999 4.51933 8.49705 4.11639 7.99999 4.11639H7.99932C7.50227 4.11639 7.09932 4.51933 7.09932 5.01639ZM7.99998 11.8306C7.58576 11.8306 7.24998 11.4948 7.24998 11.0806V7.29627C7.24998 6.88206 7.58576 6.54627 7.99998 6.54627C8.41419 6.54627 8.74998 6.88206 8.74998 7.29627V11.0806C8.74998 11.4948 8.41419 11.8306 7.99998 11.8306Z"
                      fill="#F04438"
                    />
                  </svg>
                </span>              
              </template>
            </div>
          </div>    

          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">
              Oggetto
            </label>
            <div class="relative">
              <input
                type="text"
                v-model="form.subject"
                :class="{'!border-error-300 !focus:border-error-300 !focus:ring-error-500/10': form.errors.subject}"
                class="transition-all w-full rounded-lg bg-white border border-gray-200 px-4 py-2.5 pr-10 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-gray-300 focus:outline-hidden focus:ring-3 focus:ring-gray-500/10 dark:focus:border-gray-800"
              />

              <template v-if="form.errors.subject">
                <span class="absolute right-3.5 top-1/2 -translate-y-1/2">
                  <svg
                    width="16"
                    height="16"
                    viewBox="0 0 16 16"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M2.58325 7.99967C2.58325 5.00813 5.00838 2.58301 7.99992 2.58301C10.9915 2.58301 13.4166 5.00813 13.4166 7.99967C13.4166 10.9912 10.9915 13.4163 7.99992 13.4163C5.00838 13.4163 2.58325 10.9912 2.58325 7.99967ZM7.99992 1.08301C4.17995 1.08301 1.08325 4.17971 1.08325 7.99967C1.08325 11.8196 4.17995 14.9163 7.99992 14.9163C11.8199 14.9163 14.9166 11.8196 14.9166 7.99967C14.9166 4.17971 11.8199 1.08301 7.99992 1.08301ZM7.09932 5.01639C7.09932 5.51345 7.50227 5.91639 7.99932 5.91639H7.99999C8.49705 5.91639 8.89999 5.51345 8.89999 5.01639C8.89999 4.51933 8.49705 4.11639 7.99999 4.11639H7.99932C7.50227 4.11639 7.09932 4.51933 7.09932 5.01639ZM7.99998 11.8306C7.58576 11.8306 7.24998 11.4948 7.24998 11.0806V7.29627C7.24998 6.88206 7.58576 6.54627 7.99998 6.54627C8.41419 6.54627 8.74998 6.88206 8.74998 7.29627V11.0806C8.74998 11.4948 8.41419 11.8306 7.99998 11.8306Z"
                      fill="#F04438"
                    />
                  </svg>
                </span>              
              </template>              
            </div>
          </div>  
        </ComponentCard>
        
        <EditorContent v-model="form.body" />      
      </div>
      <div class="md:col-span-3">
        <ComponentCard title="Impostazioni">
          <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">
              Prezzo base
            </label>
            <div class="relative">
              <span
                class="absolute left-0 top-1/2 -translate-y-1/2 border-r border-gray-200 px-3.5 py-3 text-gray-500"
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-currency-euro" viewBox="0 0 16 16">
                  <path d="M4 9.42h1.063C5.4 12.323 7.317 14 10.34 14c.622 0 1.167-.068 1.659-.185v-1.3c-.484.119-1.045.17-1.659.17-2.1 0-3.455-1.198-3.775-3.264h4.017v-.928H6.497v-.936q-.002-.165.008-.329h4.078v-.927H6.618c.388-1.898 1.719-2.985 3.723-2.985.614 0 1.175.05 1.659.177V2.194A6.6 6.6 0 0 0 10.341 2c-2.928 0-4.82 1.569-5.244 4.3H4v.928h1.01v1.265H4v.928z"/>
                </svg>  
              </span>
              <input
                v-model="form.price"
                type="number"
                placeholder="0.00"
                class="pl-[62px] transition-all w-full rounded-lg bg-white border border-gray-200 px-4 py-2.5 pr-10 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-gray-300 focus:outline-hidden focus:ring-3 focus:ring-gray-500/10"
              />
            </div>
          </div> 

          <Button class="w-full" @click="save" :disabled="form.processing">
            Salva
          </Button>
        </ComponentCard>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { useForm, usePage, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import EditorContent from '@/components/forms/FormElements/EditorContent.vue';
import ComponentCard from '@/components/common/ComponentCard.vue'
import Button from '@/components/ui/Button.vue';
import Breadcrumb from '@/components/ui/Breadcrumb.vue';

type ReminderEmailTemplate = {
  id?: number,
  title: string,
  subject: string,
  body: string,
  price: number,
  order?: number
}

const reminderEmailTemplate = computed<ReminderEmailTemplate>(() => usePage().props.reminderEmailTemplate as ReminderEmailTemplate)
const pageTitle = computed(() => reminderEmailTemplate.value?.id ? 'Modifica template' : 'Nuovo template')
const form = useForm(reminderEmailTemplate.value)

const breadcrumbItems = [
  { label: 'Dashboard', href: '/' }, 
  { label: 'Lista template', href: route('reminder-email-templates.index') }, 
  reminderEmailTemplate.value?.id ? { label: 'Modifica template' } : { label: 'Nuovo template' }
]

const save = () => {
  if (!form.id) {
    form.post(
      route('reminder-email-templates.store')
    )
  } else {
    form.put(
      route('reminder-email-templates.update', { reminder_email_template: form.id })
    )
  }
}
</script>