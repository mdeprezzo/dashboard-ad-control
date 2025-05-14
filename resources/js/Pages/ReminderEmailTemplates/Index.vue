<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="t('pages.reminder_templates.index.title')" />

    <div class="grid gap-4">
      <div class="flex justify-end">
        <Link 
          :href="route('reminder-email-templates.create')" 
          class="inline-flex items-center justify-center font-medium gap-2 rounded-lg transition px-5 py-3.5 text-sm bg-brand-500 text-white shadow-theme-xs hover:bg-brand-600 disabled:bg-brand-300"
        >
          {{ t('pages.reminder_templates.index.buttons.add') }}
        </Link>
      </div>

      <draggable
        v-model="form.orders"
        :group="{ name: 'tasks', pull: true, put: true }"
        item-key="id"
        class="space-y-4"
        @change="updateOrder"
      >
        <template #item="{ element }">
          <div
            :key="element.id"
            draggable="true"
            class="p-5 bg-white border border-gray-200 cursor-pointer task rounded-xl shadow-theme-sm"
          >
            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
              <div class="flex items-center w-full gap-4">
                <span class="text-gray-400">
                  <MenuIcon class="w-5 h-5" />
                </span>
                <label :for="`taskCheckbox${element.id}`" class="w-full cursor-pointer">
                  <div class="relative">
                    <p class="-mt-0.5 text-base text-gray-800">
                      {{ element.title }}
                    </p>
                  </div>
                </label>
              </div>

              <div class="space-x-2 flex items-center">
                <PencilIcon class="cursor-pointer text-gray-700 hover:text-blue-500" @click="editTemplate(element)" />
                <TrashIcon @click="toggleConfirmDeleteModal(element)" class="cursor-pointer hover:text-red-500 text-gray-700" />
              </div>
            </div>  
          </div>      
        </template>
      </draggable>
    </div>

    <ConfirmDeleteDialog 
      :show="showConfirmDeleteModal"
      @close="toggleConfirmDeleteModal"
      :item="itemToDelete"
    />    
  </AdminLayout>
</template>

<script setup lang="ts">
import { useForm, usePage, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n'
import draggable from 'vuedraggable'
import {
  CheckIcon,
  MenuIcon,
  TrashIcon,
  PencilIcon,
} from "../../icons";

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import ConfirmDeleteDialog from '@/Pages/ReminderEmailTemplates/ConfirmDeleteDialog.vue';

type ReminderEmailTemplate = {
  id?: number,
  title: string,
  subject: string,
  body: string,
  price: number,
  order?: number
}

type PaginateLink = {
  active: boolean,
  label: string,
  url: string|null  
}

type ReminderEmailTemplates = {
  current_page: Number,
  data: ReminderEmailTemplate[],
  first_page_url: string
  from: Number,
  last_page: Number,
  last_page_url: string,
  links: PaginateLink[],
  next_page_url: string|null
  path: string,
  per_page: Number,
  prev_page_url: string|null,
  to: Number,
  total: Number,
}

const { t } = useI18n()

const reminderEmailTemplates = computed<ReminderEmailTemplates>(() => usePage().props.reminderEmailTemplates as ReminderEmailTemplates)

const form = useForm({
  orders: reminderEmailTemplates.value?.data,
  moved: null
})

const updateOrder = (payload: any) => {
  form.moved = payload.moved
  
  form.orders.forEach((o, i) => o.order = i)

  form.put(
    route('reminder-email-templates.order-update'),
    {
      only: ['reminderEmailTemplates']
    }
  )
}

const editTemplate = (item: ReminderEmailTemplate) => {
  router.visit(route('reminder-email-templates.edit', { reminder_email_template: item.id }))
}

const itemToDelete = ref({})
const showConfirmDeleteModal = ref(false)
const toggleConfirmDeleteModal = (item = {}) => {
  itemToDelete.value = item
  showConfirmDeleteModal.value = !showConfirmDeleteModal.value
}

watch(reminderEmailTemplates, val => {
  form.orders = val.data
}, { deep: true })
</script>