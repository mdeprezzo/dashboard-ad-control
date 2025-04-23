<template>
  <AdminLayout>
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>

          <Button @click="toggleImportModal">Importa report</Button>
        </div>

        <BaseTable 
          :headers="headers"
          :paginatedItems="reports" 
          @change="changePage" 
        >
          <template #item_id="{ item }">
            <a :href="item.listing_url" target="_blank" class="hover:underline hover:text-blue-700">{{ item.item_id }}</a>
          </template>

          <template #status="{ item }">
            <Badge :color="getStatusColor(item)">{{ t(`reports.status.${item.status ?? 'pending'}`) }}</Badge>
          </template>

          <template #actions="{ item }">
            <div class="flex items-center justify-between">
              <EyeIcon 
                @click="show(item)"
                class="cursor-pointer hover:text-red-500 text-gray-700"
              />

              <TrashIcon 
                @click="toggleConfirmDeleteModal(item)"
                class="cursor-pointer hover:text-red-500 text-gray-700"
              />
            </div>
          </template>
        </BaseTable>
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
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n'
import {
  EyeIcon,
  TrashIcon
} from "@/icons";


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
    label: 'ID',
    key: 'item_id'
  },
  {
    label: 'CATEGORIA',
    key: 'product_detailed_category_model'
  },
  {
    label: 'PIATTAFORMA',
    key: 'platform'
  },
  {
    label: 'NAZIONE PIATTAFORMA',
    key: 'platform_country'
  },
  {
    label: 'MERCATO PIATTAFORMA',
    key: 'platform_market'
  },  
  {
    label: 'TIPOLOGIA PIATTAFORMA',
    key: 'platform_type'
  }, 
  {
    label: 'ANNO',
    key: 'fiscal_year'
  },      
  {
    label: 'VENDITORE',
    key: 'seller.name'
  },
  {
    label: 'STATO',
    key: 'status'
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
  router.visit(route('report.show', { report: item }))
}

const deleteReport = (item) => {

}

const getStatusColor = (item) => {
  switch (item.status) {
    case 'active':
      return 'success'

    case 'removed':
      return 'error'

    default:
      return 'warning'
  }
}
</script>
