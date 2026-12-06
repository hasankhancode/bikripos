<script setup>
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Store } from '@lucide/vue';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

const page = usePage();

const branches = computed(() => page.props.auth?.branches ?? []);
const activeBranch = computed(() => page.props.auth?.branch ?? null);

const switchBranch = (branchId) => {
    const id = Number(branchId);
    if (!id || id === activeBranch.value?.id) {
        return;
    }

    router.post(
        '/branch/switch',
        { branch_id: id },
        { preserveScroll: true },
    );
};
</script>

<template>
    <div v-if="branches.length > 0" class="flex items-center gap-1.5">
        <Select
            :model-value="activeBranch ? String(activeBranch.id) : undefined"
            @update:model-value="switchBranch"
        >
            <SelectTrigger class="h-8 w-auto min-w-[140px] gap-1.5 text-xs">
                <Store class="size-3.5 text-muted-foreground" />
                <SelectValue placeholder="Branch" />
            </SelectTrigger>
            <SelectContent>
                <SelectItem
                    v-for="branch in branches"
                    :key="branch.id"
                    :value="String(branch.id)"
                >
                    {{ branch.name }}
                </SelectItem>
            </SelectContent>
        </Select>
    </div>
</template>
