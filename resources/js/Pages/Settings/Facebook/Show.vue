<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="t('pages.settings.facebook.title')" />

    <div class="flex md:justify-end mb-4">
      <Button @click="save" :disabled="form.processing">{{ t('pages.reminder_templates.edit.buttons.save') }}</Button>      
    </div>

    <div class="grid grid-cols-1 gap-4 md:gap-6">
      <ComponentCard :title="t('pages.settings.facebook.subtitle')">
        <div class="grid md:grid-cols-2 grid-cols-1 gap-4">
          <div class="space-y-4">
            <div class="w-full xl:w-1/2">
              <label class="mb-1.5 block text-sm font-medium text-gray-700">
                Username
              </label>

              <div class="relative">
                <input
                  type="email"
                  placeholder="Username"
                  v-model="form.username"
                  class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10"
                  :class="{'!border-error-300 !focus:border-error-300 !focus:ring-error-500/10': form.errors.username}"
                />

                <template v-if="form.errors.username">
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

            <div class="w-full xl:w-1/2">
              <label class="mb-1.5 block text-sm font-medium text-gray-700">
                Password
              </label>
              <div class="relative">
                <input
                  type="password"
                  placeholder="Password"
                  v-model="form.password"
                  class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10"
                  :class="{'!border-error-300 !focus:border-error-300 !focus:ring-error-500/10': form.errors.password}"
                />

                <template v-if="form.errors.password">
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

            <hr>

            <div class="w-full xl:w-1/2">
              <div>
                <p class="mb-2 text-xs leading-normal text-gray-500">{{ t('labels.login_status') }}</p>
                <Badge :color="getStatusColor()"><span v-if="form.status">{{ t('fb_login.statuses.active') }}</span><span v-else>{{ t('fb_login.statuses.expired') }}</span></Badge>
              </div>
            </div>            
          </div>
        </div>
      </ComponentCard>  
    </div>
  </AdminLayout>  
</template>

<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import { useI18n } from 'vue-i18n'

import AdminLayout from '@/components/layouts/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import Button from '@/components/ui/Button.vue';
import Badge from '@/components/ui/Badge.vue';

const emit = defineEmits(['success'])

const { t } = useI18n()

const settings = computed(() => usePage().props.settings)

const form = useForm(settings.value)

const save = () => {
  form.put(
    route('settings.facebook.update'),
    {
      only: ['settings', 'errors'],
      onSuccess: () => emit('success')
    }
  )
}

const getStatusColor = () => {
  return form.status ? 'success' : 'error';
}
</script>