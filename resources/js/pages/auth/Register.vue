<script setup>
import { Form, Head } from '@inertiajs/vue3';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Spinner } from '@/components/ui/spinner';
import { useI18n } from '@/composables/useI18n';
import { login } from '@/routes';
import { store } from '@/routes/register';
import { ref } from 'vue';

const { t } = useI18n();

const props = defineProps({
    passwordRules: { type: String, default: '' },
    plans: { type: Array, default: () => [] },
    selectedPlan: { type: String, default: '' },
});

const selectedPlanId = ref(
    props.selectedPlan || (props.plans[0] ? String(props.plans[0].id) : ''),
);
</script>

<template>
    <Head :title="t('auth.createShop')" />

    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">
            {{ t('auth.registerTitle') }}
        </h1>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ t('auth.registerSubtitle') }}
        </p>
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
            <FormField
                :label="t('auth.shopNameLabel')"
                for-id="shop_name"
                :error="errors.shop_name"
                required
            >
                <Input
                    id="shop_name"
                    type="text"
                    name="shop_name"
                    required
                    v-focus
                    :tabindex="1"
                    placeholder="Bismillah Super Shop"
                />
            </FormField>

            <FormField
                label="Select Plan (7-Day Free Trial)"
                for-id="plan_id"
                :error="errors.plan_id"
                required
            >
                <input type="hidden" name="plan_id" :value="selectedPlanId" />
                <Select v-model="selectedPlanId">
                    <SelectTrigger id="plan_id">
                        <SelectValue placeholder="Choose a plan" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem
                            v-for="plan in plans"
                            :key="plan.id"
                            :value="String(plan.id)"
                        >
                            {{ plan.name }} — ৳{{
                                Number(plan.price_monthly).toLocaleString()
                            }}/mo
                        </SelectItem>
                    </SelectContent>
                </Select>
            </FormField>

            <FormField
                :label="t('auth.ownerNameLabel')"
                for-id="name"
                :error="errors.name"
                required
            >
                <Input
                    id="name"
                    type="text"
                    name="name"
                    required
                    :tabindex="2"
                    autocomplete="name"
                    placeholder="Hasan Mahmud"
                />
            </FormField>

            <FormField
                :label="t('auth.phoneLabel')"
                for-id="phone"
                :error="errors.phone"
                required
            >
                <Input
                    id="phone"
                    type="tel"
                    name="phone"
                    required
                    :tabindex="3"
                    autocomplete="tel"
                    placeholder="017XXXXXXXX"
                />
            </FormField>

            <FormField
                :label="t('auth.emailLabel')"
                for-id="email"
                :error="errors.email"
                required
            >
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    :tabindex="4"
                    autocomplete="email"
                    placeholder="owner@shop.com"
                />
            </FormField>

            <FormField
                :label="t('auth.passwordLabel')"
                for-id="password"
                :error="errors.password"
                required
            >
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="5"
                    autocomplete="new-password"
                    :placeholder="t('auth.passwordLabel')"
                    :passwordrules="passwordRules"
                />
            </FormField>

            <FormField
                :label="t('auth.confirmPasswordLabel')"
                for-id="password_confirmation"
                :error="errors.password_confirmation"
                required
            >
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    :tabindex="6"
                    autocomplete="new-password"
                    :placeholder="t('auth.confirmPasswordLabel')"
                    :passwordrules="passwordRules"
                />
            </FormField>

            <Button
                type="submit"
                class="mt-2 w-full"
                :tabindex="7"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                {{ t('auth.createShop') }}
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            {{ t('auth.alreadyRegistered') }}
            <TextLink
                :href="login()"
                :tabindex="8"
                class="font-medium text-primary"
            >
                {{ t('auth.signIn') }}
            </TextLink>
        </div>
    </Form>
</template>
