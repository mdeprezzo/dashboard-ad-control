<template>
  <AdminLayout>
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-gray-800">{{ t('pages.dashboard.title') }}</h2>

          <Button @click="toggleImportModal">{{ t('pages.dashboard.buttons.import') }}</Button>
        </div>

        <ComponentCard>
          <BaseTable 
            :headers="headers"
            :paginatedItems="reports" 
            @change="changePage" 
          >
            <template #code="{ item }">
              <Link :href="route('reports.show', { report: item.id })" class="hover:underline hover:text-blue-700">{{ item.code }}</Link>
            </template>

            <template #status="{ item }">
              <Badge :color="getStatusColor(item)">{{ t(`reports.status.${item.status ?? 'pending'}`) }}</Badge>
            </template>

            <template #pending_count="{ item }">
              <Badge color="success">{{ item.pending_count }}</Badge>
            </template>            

            <template #closed_count="{ item }">
              <Badge color="error">{{ item.closed_count }}</Badge>
            </template>

            <template #actions="{ item }">
              <div class="flex items-center justify-end space-x-2">
                <EyeIcon 
                  @click="show(item)"
                  class="cursor-pointer hover:text-blue-500 text-gray-700"
                />

                <TrashIcon 
                  @click="toggleConfirmDeleteModal(item)"
                  class="cursor-pointer hover:text-red-500 text-gray-700"
                />
              </div>
            </template>
          </BaseTable>
        </ComponentCard>
      </div>
    </div>
    
    <ImportFormDialog 
      :show="showImportModal" 
      @close="toggleImportModal" 
    />
    <ConfirmDeleteDialog 
      :show="showConfirmDeleteModal"
      @close="toggleConfirmDeleteModal"
      :report="reportToDelete"
    />
  </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n'
import {
  EyeIcon,
  TrashIcon
} from "@/icons";

import ComponentCard from '@/components/common/ComponentCard.vue';
import AdminLayout from '@/components/layouts/AdminLayout.vue'
import BaseTable from '@/components/tables/basic-tables/BaseTable.vue';
import Button from '@/components/ui/Button.vue';
import Badge from '@/components/ui/Badge.vue';
import ImportFormDialog from '@/Pages/Reports/ImportFormDialog.vue';
import ConfirmDeleteDialog from '@/Pages/Reports/ConfirmDeleteDialog.vue';

const reports = computed(() => usePage().props.reports)

const { t } = useI18n()

const headers = ref([
  {
    label: t('pages.dashboard.table.headers.id'),
    key: 'id'
  },
  {
    label: t('pages.dashboard.table.headers.code'),
    key: 'code'
  },
  {
    label: t('pages.dashboard.table.headers.status'),
    key: 'status'
  },
  {
    label: t('pages.dashboard.table.headers.open_case'),
    key: 'pending_count'
  },    
  {
    label: t('pages.dashboard.table.headers.closed_case'),
    key: 'closed_count'
  },   
])

const showImportModal = ref(false)
const toggleImportModal = () => {
  showImportModal.value = !showImportModal.value
}

const reportToDelete = ref({})
const showConfirmDeleteModal = ref(false)
const toggleConfirmDeleteModal = (item = {}) => {
  reportToDelete.value = item
  showConfirmDeleteModal.value = !showConfirmDeleteModal.value
}

const changePage = (page) => {
  router.visit(page)
}

const show = (item) => {
  router.visit(route('reports.show', { report: item }))
}

const getStatusColor = (item) => {
  switch (item.status) {
    case 'completed':
      return 'success'

    default:
      return 'warning'
  }
}
</script>
