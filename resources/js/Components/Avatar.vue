<script setup>
defineProps({
  name: {
    type: String,
    required: true
  },
  size: {
    type: String,
    default: 'md' // sm, md, lg
  },
  variant: {
    type: String,
    default: 'user' // user, doctor, patient
  }
});

const sizeClasses = {
  sm: 'h-8 w-8 text-sm',
  md: 'h-10 w-10 text-sm',
  lg: 'h-12 w-12 text-base'
};

const variantGradients = {
  user: 'from-sky-400 to-blue-500',
  doctor: 'from-emerald-400 to-green-500',
  patient: 'from-indigo-400 to-purple-500'
};
</script>

<template>
  <div 
    :class="[
      'rounded-full flex items-center justify-center font-semibold uppercase text-white',
      sizeClasses[size],
      `bg-gradient-to-r ${variantGradients[variant]}`
    ]"
  >
    {{ name.charAt(0).toUpperCase() }}
  </div>
</template>

