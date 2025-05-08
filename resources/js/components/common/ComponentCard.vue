<template>
  <div
    :class="[
      'rounded-2xl border border-gray-200 bg-white print:rounded-none print:border-none',
      className,
    ]"
  >
    <!-- Card Header -->
    <template v-if="$slots.header || title || desc">
      <div class="px-6 py-5">
        <slot v-if="$slots.header" name="header"></slot>
        <template v-else>
          <h3 class="text-base font-medium text-gray-800">
            {{ title }}
          </h3>
          <p v-if="desc" class="mt-1 text-sm text-gray-500">
            {{ desc }}
          </p>
        </template>
      </div>
    </template>

    <!-- Card Body -->
    <div class="p-4 border-t border-gray-100 sm:p-6 print:p-0 print:border-none">
      <div class="space-y-5">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { defineProps } from 'vue'

interface Props {
  title?: string
  className?: string
  desc?: string
}

defineProps<Props>()
</script>
