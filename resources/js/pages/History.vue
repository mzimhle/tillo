<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <Header title="History" :cart-item-count="cartItemCount" @cart-click="handleCartClick" />

        <!-- Main Content -->
        <main class="container mx-auto px-12 py-12 table-container">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">Order History</h2>
            <!-- Products Grid -->
            <table class="table custom-table" width="100%">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Order ID</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Date</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Total</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="orders.length === 0">
                        <td colspan="4" class="text-center">No orders available.</td>
                    </tr>
                    <tr v-for="order in orders" :key="order.id">
                        <td class="border-t px-4 py-2 text-sm text-gray-700 dark:text-gray-300"><a :href="`/history/${order.order_number}`">{{ order.order_number }}</a></td>
                        <td class="border-t px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ useDateFormat(order.created_at, 'MM/DD/YYYY') }}</td>
                        <td class="border-t px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ formatCurrency(order.total) }}</td>
                        <td class="border-t px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ order.status }}</td>
                    </tr>
                </tbody>
            </table>
            <!-- Pagination -->
            <div v-if="pagination.last_page > 1" class="mt-12">
                <Pagination :current-page="pagination.current_page" :total-pages="pagination.last_page" @page-change="handlePageChange" />
            </div>
        </main>

    </div>
</template>

<script setup lang="ts">
import { useCart } from '@/composables/useCart';
import type { Order } from '@/types/product';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Header from '../components/Header.vue';
import Pagination from '../components/Pagination.vue';
import { useDateFormat } from '@vueuse/core'

// State
const cartItemCount = ref(0);
const wishlistedProducts = ref<number[]>([]);
const { addToCart } = useCart();

const handleCartClick = () => {
    // In a real app, you'd navigate to cart page or open cart modal
};

interface PaginationData {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

interface Props {
    orders: Order[];
    pagination: PaginationData;
}

const props = defineProps<Props>();

const handlePageChange = (page: number) => {
    router.get(
        '/history',
        {
            page,
        },
        {
            preserveState: true,
            replace: true,
        },
    );
};

const formatCurrency = (value: number) => {
  return new Intl.NumberFormat('en-GB', {
    style: 'currency',
    currency: 'GBP',
  }).format(value)
}
</script>
<style scoped>
.table-container {
  overflow-x: auto;
  margin: 20px 0;
}

.custom-table {
  width: 100%;
  border-collapse: collapse;
  font-family: sans-serif;
  text-align: left;
}

.custom-table th {
  background-color: var(--color-blue-600); /* Vue Green */
  color: white;
  padding: 12px 15px;
  font-weight: 600;
}

.custom-table td {
  padding: 12px 15px;
  border-bottom: 1px solid #dddddd;
}

/* Zebra striping */
.custom-table tbody tr:nth-child(even) {
  background-color: #f3f3f3;
}

/* Hover effect */
.custom-table tbody tr:hover {
  background-color: #f1f9f5;
  cursor: pointer;
}
</style>
