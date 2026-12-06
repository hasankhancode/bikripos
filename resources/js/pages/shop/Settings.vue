<script setup>
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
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
import { Textarea } from '@/components/ui/textarea';
import { useI18n } from '@/composables/useI18n';

const props = defineProps({
    tenant: { type: Object, required: true },
});

const { t } = useI18n();

const previewUrl = ref(props.tenant.logo_url ?? null);

const form = useForm({
    name: props.tenant.name ?? '',
    business_type: props.tenant.business_type ?? 'retail',
    phone: props.tenant.phone ?? '',
    email: props.tenant.email ?? '',
    address: props.tenant.address ?? '',
    tax_rate: props.tenant.tax_rate ?? '0',
    locale: props.tenant.locale ?? 'en',
    logo: null,
});

const onLogoChange = (event) => {
    const file = event.target.files?.[0] ?? null;
    form.logo = file;
    if (file) {
        previewUrl.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'patch',
    })).post('/shop/settings', {
        preserveScroll: true,
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="t('shop.title')" />

    <div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6">
        <PageHeader
            :title="t('shop.title')"
            :description="t('shop.subtitle')"
        />

        <form @submit.prevent="submit">
            <Card>
                <CardHeader>
                    <CardTitle class="text-base">{{
                        t('shop.title')
                    }}</CardTitle>
                </CardHeader>

                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <FormField
                        label="Shop Logo"
                        for-id="shop-logo"
                        :error="form.errors.logo"
                        hint="PNG, JPG or WEBP up to 2MB"
                        class="sm:col-span-2"
                    >
                        <div class="flex items-center gap-4">
                            <img
                                v-if="previewUrl"
                                :src="previewUrl"
                                alt="Shop Logo"
                                class="size-14 rounded-md border border-border object-cover"
                            />
                            <Input
                                id="shop-logo"
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                @change="onLogoChange"
                            />
                        </div>
                    </FormField>

                    <FormField
                        :label="t('shop.name')"
                        for-id="shop-name"
                        :error="form.errors.name"
                        required
                        class="sm:col-span-2"
                    >
                        <Input id="shop-name" v-model="form.name" required />
                    </FormField>

                    <FormField
                        :label="t('shop.businessType')"
                        for-id="business-type"
                        :error="form.errors.business_type"
                        required
                    >
                        <Select v-model="form.business_type">
                            <SelectTrigger id="business-type">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="retail"
                                    >General Retail</SelectItem
                                >
                                <SelectItem value="super_shop"
                                    >Super Shop / Mini Mart</SelectItem
                                >
                                <SelectItem value="pharmacy"
                                    >Pharmacy</SelectItem
                                >
                                <SelectItem value="electronics"
                                    >Electronics</SelectItem
                                >
                                <SelectItem value="fashion"
                                    >Fashion & Clothing</SelectItem
                                >
                            </SelectContent>
                        </Select>
                    </FormField>

                    <FormField
                        :label="t('shop.locale')"
                        for-id="shop-locale"
                        :error="form.errors.locale"
                        required
                    >
                        <Select v-model="form.locale">
                            <SelectTrigger id="shop-locale">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="en">English</SelectItem>
                                <SelectItem value="bn">বাংলা (Bangla)</SelectItem>
                            </SelectContent>
                        </Select>
                    </FormField>

                    <FormField
                        :label="t('shop.phone')"
                        for-id="shop-phone"
                        :error="form.errors.phone"
                    >
                        <Input
                            id="shop-phone"
                            v-model="form.phone"
                            placeholder="017XXXXXXXX"
                        />
                    </FormField>

                    <FormField
                        :label="t('shop.email')"
                        for-id="shop-email"
                        :error="form.errors.email"
                    >
                        <Input
                            id="shop-email"
                            v-model="form.email"
                            type="email"
                        />
                    </FormField>

                    <FormField
                        :label="t('shop.taxRate')"
                        for-id="shop-tax"
                        :error="form.errors.tax_rate"
                        required
                    >
                        <Input
                            id="shop-tax"
                            v-model="form.tax_rate"
                            type="number"
                            step="0.01"
                            min="0"
                            max="100"
                        />
                    </FormField>

                    <FormField
                        :label="t('shop.address')"
                        for-id="shop-address"
                        :error="form.errors.address"
                        class="sm:col-span-2"
                    >
                        <Textarea
                            id="shop-address"
                            v-model="form.address"
                            rows="3"
                        />
                    </FormField>
                </CardContent>

                <CardFooter
                    class="flex justify-end border-t border-border pt-4"
                >
                    <Button type="submit" :disabled="form.processing">
                        <Spinner v-if="form.processing" />
                        {{ t('common.save') }}
                    </Button>
                </CardFooter>
            </Card>
        </form>
    </div>
</template>
