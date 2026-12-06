<script setup>
import { ref } from 'vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Plus, Power, Trash2 } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
import { PageHeader } from '@/components/ui/page-header';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import {
    Table,
    TableBody,
    TableCell,
    TableEmpty,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Textarea } from '@/components/ui/textarea';

defineProps({
    announcements: { type: Array, default: () => [] },
});

const modalOpen = ref(false);
const form = useForm({
    title: '',
    message: '',
    type: 'info',
    starts_at: '',
    ends_at: '',
    is_active: true,
});

const submit = () => {
    form.post('/admin/announcements', {
        preserveScroll: true,
        onSuccess: () => {
            modalOpen.value = false;
            form.reset();
        },
    });
};

const toggle = (id) => {
    router.post(
        `/admin/announcements/${id}/toggle`,
        {},
        { preserveScroll: true },
    );
};

const remove = (id) => {
    router.delete(`/admin/announcements/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Platform Announcements" />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            title="Platform Announcements"
            description="Broadcast notices shown on all shop dashboards"
        >
            <template #actions>
                <Button type="button" @click="modalOpen = true">
                    <Plus class="size-4" />
                    New Announcement
                </Button>
            </template>
        </PageHeader>

        <Card>
            <CardContent class="p-0">
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Title</TableHead>
                            <TableHead>Message</TableHead>
                            <TableHead>Type</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead align="right">Actions</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableEmpty
                            v-if="announcements.length === 0"
                            :colspan="5"
                            message="No announcements yet."
                        />
                        <TableRow v-for="a in announcements" :key="a.id">
                            <TableCell class="font-medium">{{
                                a.title
                            }}</TableCell>
                            <TableCell
                                class="max-w-md truncate text-muted-foreground"
                                >{{ a.message }}</TableCell
                            >
                            <TableCell
                                ><Badge
                                    variant="secondary"
                                    class="capitalize"
                                    >{{ a.type }}</Badge
                                ></TableCell
                            >
                            <TableCell>
                                <Badge
                                    :variant="
                                        a.is_active ? 'default' : 'secondary'
                                    "
                                >
                                    {{ a.is_active ? 'Active' : 'Inactive' }}
                                </Badge>
                            </TableCell>
                            <TableCell align="right">
                                <div class="inline-flex items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        @click="toggle(a.id)"
                                    >
                                        <Power class="size-4" />
                                    </Button>
                                    <Button
                                        type="button"
                                        variant="ghost"
                                        size="icon-sm"
                                        class="text-destructive"
                                        @click="remove(a.id)"
                                    >
                                        <Trash2 class="size-4" />
                                    </Button>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>

        <Dialog v-model:open="modalOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>New Announcement</DialogTitle>
                </DialogHeader>
                <form class="grid gap-4" @submit.prevent="submit">
                    <FormField
                        label="Title"
                        :error="form.errors.title"
                        required
                    >
                        <Input v-model="form.title" required />
                    </FormField>
                    <FormField label="Type" :error="form.errors.type" required>
                        <Select v-model="form.type">
                            <SelectTrigger><SelectValue /></SelectTrigger>
                            <SelectContent>
                                <SelectItem value="info">Info</SelectItem>
                                <SelectItem value="success"
                                    >Offer / Good News</SelectItem
                                >
                                <SelectItem value="warning"
                                    >Maintenance / Warning</SelectItem
                                >
                            </SelectContent>
                        </Select>
                    </FormField>
                    <FormField
                        label="Message"
                        :error="form.errors.message"
                        required
                    >
                        <Textarea v-model="form.message" rows="3" required />
                    </FormField>
                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="modalOpen = false"
                            >Cancel</Button
                        >
                        <Button type="submit" :disabled="form.processing">
                            <Spinner v-if="form.processing" />
                            Publish
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
