<script setup>
defineProps({
    pesan: String,
});
</script>

<template>
    <div style="padding: 2rem; font-family: sans-serif;">
        <h1>Dashboard Keuangan Pribadi</h1>
        <p>{{ pesan }}</p>
    </div>
</template>
