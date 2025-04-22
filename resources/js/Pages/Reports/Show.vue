<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="`Dettaglio report ${report.item_id }`" />

    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12">
        <div class="p-5 mb-6 border border-gray-200 rounded-2xl lg:p-6">
          <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
            <div class="flex flex-col items-center w-full gap-6 xl:flex-row">
              <div
                class="w-20 h-20 overflow-hidden border border-gray-200 rounded-full dark:border-gray-800"
              >
                <img src="/images/user/owner.jpg" alt="user" />
              </div>
              <div class="order-3 xl:order-2">
                <h4
                  class="mb-2 text-lg font-semibold text-center text-gray-800 xl:text-left"
                >
                  {{ report.seller?.name }}
                </h4>
                <div
                  class="flex flex-col items-center gap-1 text-center xl:flex-row xl:gap-3 xl:text-left"
                >
                  <p class="text-sm text-gray-500">{{ report.seller.country }}</p>
                </div>
              </div>
              <div class="flex items-center order-2 gap-2 grow xl:order-3 xl:justify-end">

              </div>
            </div>
          </div>
        </div>    

        <div class="p-5 mb-6 border border-gray-200 rounded-2xl lg:p-6">
          <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
            <div>
              <h4 class="text-lg font-semibold text-gray-800 lg:mb-6">
                Dettagli annuncio
              </h4>

              <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                <div>
                  <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">First Name</p>
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">Musharof</p>
                </div>

                <div>
                  <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Last Name</p>
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">Chowdhury</p>
                </div>

                <div>
                  <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">
                    Email address
                  </p>
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                    randomuser@pimjo.com
                  </p>
                </div>

                <div>
                  <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Phone</p>
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">+09 363 398 46</p>
                </div>

                <div>
                  <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Bio</p>
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">Team Manager</p>
                </div>
              </div>
            </div>

            <Badge :color="getStatusColor">{{ t(`reports.status.${report.status ?? 'pending'}`) }}</Badge>
          </div>
        </div>          
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n'

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import Badge from '@/components/ui/Badge.vue';

const { t } = useI18n()

const report = computed(() => usePage().props.report)

const getStatusColor = computed(() => {
  switch (report.value.status) {
    case 'active':
      return 'success'

    case 'removed':
      return 'error'

    default:
      return 'warning'
  }
})
</script>