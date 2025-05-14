<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="t('pages.report.index.title', {report_id: report.code})" />

    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12">
        <ComponentCard>
          <div class="flex gap-3 items-center justify-between">
              <div class="relative">
                <button class="absolute -translate-y-1/2 left-4 top-1/2">
                  <svg
                    class="fill-gray-500 dark:fill-gray-400"
                    width="20"
                    height="20"
                    viewBox="0 0 20 20"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      fill-rule="evenodd"
                      clip-rule="evenodd"
                      d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z"
                      fill=""
                    />
                  </svg>
                </button>
                <input
                  type="text"
                  :placeholder="t('pages.report.index.search')"
                  v-model="searchQuery"
                  class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-[42px] pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 xl:w-[300px]"
                />
              </div>

              <Button variant="outline" size="sm" :startIcon="FilterIcon" @click="openFilterFormDialog">Filtri</Button>
          </div>

          <BaseTable 
            :headers="headers"
            :paginatedItems="reportItems" 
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
    </div>
    
    <ConfirmDeleteDialog 
      :show="showConfirmDeleteModal"
      @close="toggleConfirmDeleteModal"
      :report="reportToDelete"
    />

    <FilterFormDialog 
      ref="filterFormDialog"
      @apply="updateFilters"
    />
  </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n'
import { useSearch } from '@/composables/useSearch'
import {
  EyeIcon,
  TrashIcon,
  FilterIcon,
} from "@/icons";

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import BaseTable from '@/components/tables/basic-tables/BaseTable.vue';
import Badge from '@/components/ui/Badge.vue';
import ConfirmDeleteDialog from '@/Pages/Reports/ConfirmDeleteDialog.vue';
import FilterFormDialog from '@/Pages/Reports/FilterFormDialog.vue';
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import ComponentCard from '@/components/common/ComponentCard.vue';
import Button from '@/components/ui/Button.vue';

const report = computed(() => usePage().props.report)
const reportItems = computed(() => usePage().props.reportItems)

const { t } = useI18n()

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
    label: t('pages.report.index.table.headers.seller'),
    key: 'seller.name'
  },
  {
    label: t('pages.report.index.table.headers.status'),
    key: 'status'
  },  
])

// search
const { searchQuery, filters } = useSearch({
  status: null,
  fiscal_year: null,
  product_detailed_category_model: null,
  seller_id: null,
})

const reportToDelete = ref(null)
const showConfirmDeleteModal = ref(false)
const toggleConfirmDeleteModal = (item = {}) => {
  reportToDelete.value = item
  showConfirmDeleteModal.value = !showConfirmDeleteModal.value
}

const filterFormDialog = ref(null)
const showFilterFormModal = ref(false)
const toggleFilterFormModal = () => {
  showFilterFormModal.value = !showFilterFormModal.value
}

const openFilterFormDialog = () => {
  filterFormDialog.value.open(report.value)
}

const changePage = (page) => {
  console.log('page', page)
  router.visit(page)
}

const show = (item) => {
  router.visit(route('reports.report-items.show', { report: item.report_id, report_item: item.id }))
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

const updateFilters = (payload) => {
  console.log(
    payload
  )
  for (let field in payload) {
    filters[field] = payload[field]
  }

  filterFormDialog.value.close()
}
</script>
