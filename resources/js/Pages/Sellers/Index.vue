<template>
  <AdminLayout>
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-gray-800">{{ t('pages.sellers.index.title') }}</h2>
        </div>

        <ComponentCard>
          <BaseTable 
            :headers="headers"
            :paginatedItems="sellers" 
            @change="changePage" 
          >
            <template #name="{ item }">
              <Link :href="route('sellers.show', { seller: item.id })" class="hover:underline hover:text-blue-700">{{ item.name }}</Link>
            </template>

            <template #items_count="{ item }">
              <Badge color="info">{{ item.items_count }}</Badge>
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
    
    <ConfirmDeleteDialog 
      :show="showConfirmDeleteModal"
      @close="toggleConfirmDeleteModal"
      :seller="sellerToDelete"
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

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import BaseTable from '@/components/tables/basic-tables/BaseTable.vue';
import Badge from '@/components/ui/Badge.vue';
import ConfirmDeleteDialog from '@/Pages/Sellers/ConfirmDeleteDialog.vue';
import ComponentCard from '@/components/common/ComponentCard.vue'

const sellers = computed(() => usePage().props.sellers)

const { t } = useI18n()

const headers = ref([
  {
    label: t('pages.sellers.index.table.headers.id'),
    key: 'id'
  },
  {
    label: t('pages.sellers.index.table.headers.name'),
    key: 'name'
  },
  {
    label: t('pages.sellers.index.table.headers.country'),
    key: 'country'
  }, 
  {
    label: t('pages.sellers.index.table.headers.items_count'),
    key: 'items_count'
  },
])

const sellerToDelete = ref({})
const showConfirmDeleteModal = ref(false)
const toggleConfirmDeleteModal = (item = {}) => {
  sellerToDelete.value = item
  showConfirmDeleteModal.value = !showConfirmDeleteModal.value
}

const changePage = (page) => {
  router.visit(page)
}

const show = (item) => {
  router.visit(route('sellers.show', { seller: item.id }))
}
</script>
