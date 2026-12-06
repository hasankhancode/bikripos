<script setup>
import { Form, Head } from '@inertiajs/vue3';
import PasswordInput from '@/components/PasswordInput.vue';
import PasskeyVerify from '@/components/PasskeyVerify.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { FormField } from '@/components/ui/form-field';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useI18n } from '@/composables/useI18n';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

const { t } = useI18n();

defineProps({
    status: { type: String, default: '' },
    canResetPassword: { type: Boolean, default: false },
});
</script>

<template>
    <Head :title="t('auth.signIn')" />

    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">
            {{ t('auth.loginTitle') }}
        </h1>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ t('auth.loginSubtitle') }}
        </p>
    </div>

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-[var(--positive)]"
    >
        {{ status }}
    </div>

    <PasskeyVerify />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
            <FormField
                :label="t('auth.identifierLabel')"
                for-id="email"
                :error="errors.email"
                required
            >
                <Input
                    id="email"
                    type="text"
                    name="email"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="username"
                    :placeholder="t('auth.identifierPlaceholder')"
                />
            </FormField>

            <div class="grid gap-1.5">
                <div class="flex items-center justify-between">
                    <Label
                        for="password"
                        class="text-sm font-medium text-foreground"
                    >
                        {{ t('auth.passwordLabel') }}
                        <span class="text-destructive">*</span>
                    </Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-xs"
                        :tabindex="5"
                    >
                        {{ t('auth.forgotPassword') }}
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    :placeholder="t('auth.passwordLabel')"
                />
                <p v-if="errors.password" class="text-xs text-destructive">
                    {{ errors.password }}
                </p>
            </div>

            <Label
                for="remember"
                class="flex items-center gap-2.5 text-sm font-normal"
            >
                <Checkbox id="remember" name="remember" :tabindex="3" />
                <span>{{ t('auth.rememberMe') }}</span>
            </Label>

            <Button
                type="submit"
                class="mt-2 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                {{ t('auth.signIn') }}
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            {{ t('auth.noAccount') }}
            <TextLink
                :href="register()"
                :tabindex="6"
                class="font-medium text-primary"
            >
                {{ t('auth.registerShop') }}
            </TextLink>
        </div>
    </Form>
</template>
