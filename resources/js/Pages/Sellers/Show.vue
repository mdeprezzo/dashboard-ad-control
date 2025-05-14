<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="t('pages.sellers.show.title', { name: seller.name })" />

    <div class="grid grid-cols-1 gap-4 md:gap-6">
      <ComponentCard title="Dettagli venditore">
        <h4
          class="mb-2 text-lg font-semibold text-center text-gray-800 xl:text-left"
        >
          {{ seller.name }}
        </h4>
        <div
          class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left"
        >
          <p class="text-sm text-gray-500">{{ seller.country }}</p>
        </div>
      </ComponentCard>      
      
      <ComponentCard>
        <BaseTable 
          :headers="headers"
          :paginatedItems="items" 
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

    <ConfirmDeleteDialog 
      :show="showConfirmDeleteModal"
      @close="toggleConfirmDeleteModal"
      :report="reportToDelete"
    />    
  </AdminLayout>
</template>

<script setup>
import { router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n'
import {
  EyeIcon,
  TrashIcon,
} from "@/icons";

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import Badge from '@/components/ui/Badge.vue';
import ComponentCard from '@/components/common/ComponentCard.vue'
import BaseTable from '@/components/tables/basic-tables/BaseTable.vue';
import ConfirmDeleteDialog from '@/Pages/Reports/ConfirmDeleteDialog.vue';

const { t } = useI18n()

const seller = computed(() => usePage().props.seller)
const items = computed(() => usePage().props.items)

const form = useForm({})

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

const headers = ref([
{
    label: t('pages.report.index.table.headers.id'),
    key: 'item_id'
  },
  {
    label: t('pages.report.index.table.headers.category'),
    key: 'product_detailed_category_model'
  },
  {
    label: t('pages.report.index.table.headers.platform'),
    key: 'platform'
  },
  {
    label: t('pages.report.index.table.headers.platform_country'),
    key: 'platform_country'
  },
  {
    label: t('pages.report.index.table.headers.platform_market'),
    key: 'platform_market'
  },  
  {
    label: t('pages.report.index.table.headers.platform_type'),
    key: 'platform_type'
  }, 
  {
    label: t('pages.report.index.table.headers.fiscal_year'),
    key: 'fiscal_year'
  },
  {
    label: t('pages.report.index.table.headers.status'),
    key: 'status'
  },    
])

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
  router.visit(route('reports.report-items.show', { report: item.report_id, report_item: item.id }))
}
</script>