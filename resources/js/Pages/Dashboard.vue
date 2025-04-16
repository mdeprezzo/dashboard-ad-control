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
            <a :href="item.listing_url" target="_blank">{{ item.item_id }}</a>
          </template>

          <template #actions="{ item }">
            <div class="flex items-center justify-between">
              <EyeIcon 
                class="cursor-pointer hover:text-red-500 text-gray-700"
              />

              <TrashIcon 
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
  </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import {
  EyeIcon,
  TrashIcon
} from "@/icons";


import AdminLayout from '@/components/layouts/AdminLayout.vue'
import BaseTable from '@/components/tables/basic-tables/BaseTable.vue';
import Button from '@/components/ui/Button.vue';
import ImportFormDialog from './Reports/ImportFormDialog.vue';

const reports = computed(() => usePage().props.reports)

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
    label: 'VENDITORE',
    key: 'seller.name'
  }
])

const showImportModal = ref(false)
const toggleImportModal = () => {
  showImportModal.value = !showImportModal.value
}

const changePage = (page) => {
  router.visit(page)
}
</script>
