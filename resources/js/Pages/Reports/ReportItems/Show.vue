<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="t('pages.report.show.title', { report_id: reportItem.item_id})" />

    <div class="grid grid-cols-1 gap-4 md:gap-6">
      <ComponentCard>
        <template #header>
          <div class="flex justify-between items-center">
            <h3 class="text-base font-medium text-gray-800">{{ t('pages.report.show.card.detail.title') }}</h3>
            <Badge :color="getStatusColor">{{ t(`reports.status.${reportItem.status ?? 'pending'}`) }}</Badge>
          </div>
        </template>
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
          <div>
            <p class="mb-2 text-xs leading-normal text-gray-500">{{ t('pages.report.index.table.headers.category') }}</p>
            <p class="text-sm font-medium text-gray-800">{{ reportItem.product_detailed_category_model }}</p>
          </div>

          <div>
            <p class="mb-2 text-xs leading-normal text-gray-500">{{ t('pages.report.index.table.headers.listing_url') }}</p>
            <p class="text-sm font-medium text-gray-800"><a :href="reportItem.listing_url" target="_new" class="hover:text-blue-500">{{ reportItem.listing_url }}</a></p>
          </div>

          <div>
            <p class="mb-2 text-xs leading-normal text-gray-500">
              {{ t('pages.report.index.table.headers.fiscal_year') }}
            </p>
            <p class="text-sm font-medium text-gray-800">
              {{ reportItem.fiscal_year }}
            </p>
          </div>

          <div>
            <p class="mb-2 text-xs leading-normal text-gray-500">{{ t('pages.report.index.table.headers.platform_country') }}</p>
            <p class="text-sm font-medium text-gray-800">{{ reportItem.platform_country }}</p>
          </div>

          <div>
            <p class="mb-2 text-xs leading-normal text-gray-500">{{ t('pages.report.index.table.headers.platform') }}</p>
            <p class="text-sm font-medium text-gray-800">{{ reportItem.platform_online_environment }}</p>
          </div>

          <div>
            <p class="mb-2 text-xs leading-normal text-gray-500">{{ t('pages.report.index.table.headers.platform_type') }}</p>
            <p class="text-sm font-medium text-gray-800">{{ reportItem.platform_type }}</p>
          </div>   

          <template v-if="paymentUrl">
            <div>
              <Button @click="paymentPage(paymentUrl)">{{ t('pages.report.show.payment_page') }}</Button>
            </div>       
          </template>
        </div>
      </ComponentCard>  

      <ComponentCard :title="t('pages.report.show.card.seller.title')">
        <h4
          class="mb-2 text-lg font-semibold text-center text-gray-800 xl:text-left"
        >
          {{ reportItem.seller?.name }}
        </h4>
        <div
          class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left"
        >
          <p class="text-sm text-gray-500">{{ reportItem.seller.country }}</p>
        </div>
      </ComponentCard>      
      
      <ComponentCard :title="t('pages.report.show.card.case_progess.title')">
        <BaseTable 
          :headers="headers"
          :items="reminders" 
        >
          <template #status="{ item }">
            <Badge :color="getReminderStatusColor(item)">{{ t(`reports.status.${item.status ?? 'pending'}`) }}</Badge>
          </template>

          <template #expired_at="{ item }">
            {{ dayjs(item.expired_at).format('DD/MM/YYYY HH:mm:ss') }}
          </template>

          <template #created_at="{ item }">
            {{ dayjs(item.created_at).format('DD/MM/YYYY HH:mm:ss') }}
          </template>          
        </BaseTable>
      </ComponentCard>
    </div>
    
    <ReminderDetailDialog 
      :show="showReminderModal" 
      @close="toggleReminderModal"     
      :reminder="selectedReminder"
    />
  </AdminLayout>
</template>

<script setup>
import { router, useForm, usePage, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n'
import dayjs from 'dayjs';
import {
  EyeIcon,
} from "@/icons";

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import Badge from '@/components/ui/Badge.vue';
import ComponentCard from '@/components/common/ComponentCard.vue'
import BaseTable from '@/components/tables/basic-tables/BaseTable.vue';
import Button from '@/components/ui/Button.vue';
import ReminderDetailDialog from '@/Pages/Reports/ReminderDetailDialog.vue'

const { t } = useI18n()

const report = computed(() => usePage().props.report)
const reportItem = computed(() => usePage().props.reportItem)
const reminders = computed(() => usePage().props.reminders)
const paymentUrl = computed(() => usePage().props.paymentUrl)

const form = useForm({})

const getStatusColor = computed(() => {
  switch (reportItem.value.status) {
    case 'active':
      return 'success'

    case 'removed':
      return 'error'

    default:
      return 'warning'
  }
})

const getReminderStatusColor = (item) => {
  switch (item.status) {
    case 'payed':
      return 'success'

    case 'expired':
      return 'error'

    default:
      return 'warning'
  }  
}

const headers = ref([
  {
    label: t('pages.report.show.table.headers.id'),
    key: 'id'
  },
  {
    label: t('pages.report.show.table.headers.subject'),
    key: 'subject'
  },  
  {
    label: t('pages.report.show.table.headers.status'),
    key: 'status'
  },  
  {
    label: t('pages.report.show.table.headers.send_at'),
    key: 'created_at'
  },   
  {
    label: t('pages.report.show.table.headers.expired_at'),
    key: 'expired_at'
  },     
])

const startProcess = () => {
  form.post(
    route('report.report-reminders.store', { report: report.value.id }),
    {
      only: ['reminders']
    }
  )
}

const selectedReminder = ref({})
const showReminderModal = ref(false)
const toggleReminderModal = (item) => {
  selectedReminder.value = item
  showReminderModal.value = !showReminderModal.value
}

const paymentPage = (url) => {
  router.visit(url)
}
</script>