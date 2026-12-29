<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const version = computed(() => page.props.version);
</script>

<template>
    <div class="flex h-full flex-1 flex-col gap-6 p-6">
        <Head title="Dashboard" />

        <Card data-test="dashboard-welcome-card">
            <CardHeader>
                <div class="flex items-center justify-between gap-4">
                    <CardTitle class="text-xl">
                        Bem-vindo ao RH Cloud, {{ user.name }}
                    </CardTitle>
                    <Badge variant="secondary">v{{ version }}</Badge>
                </div>
                <CardDescription>
                    Painel base inicializado e pronto para receber os módulos de
                    Recursos Humanos.
                </CardDescription>
            </CardHeader>
        </Card>
    </div>
</template>
