<script setup>
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useI18n } from '@/composables/useI18n';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

const { t } = useI18n();

defineProps({
    status: { type: String, default: '' },
});
</script>

<template>
    <Head :title="t('auth.verifyEmailTitle')" />

    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold tracking-tight text-foreground">
            {{ t('auth.verifyEmailTitle') }}
        </h1>
        <p class="mt-1 text-sm text-muted-foreground">
            {{ t('auth.verifyEmailSubtitle') }}
        </p>
    </div>

    <div
        v-if="status === 'verification-link-sent'"
        class="mb-4 rounded-md border border-border bg-accent px-3 py-2 text-center text-sm font-medium text-accent-foreground"
    >
        {{ t('auth.verifyEmailSent') }}
    </div>

    <Form
        v-bind="send.form()"
        class="space-y-4 text-center"
        v-slot="{ processing }"
    >
        <Button :disabled="processing" class="w-full">
            <Spinner v-if="processing" />
            {{ t('auth.resendVerification') }}
        </Button>

        <TextLink :href="logout()" as="button" class="mx-auto block text-sm">
            {{ t('common.logout') }}
        </TextLink>
    </Form>
</template>
