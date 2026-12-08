<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const notifications = ref([]);

onMounted(() => {
    if (window.Echo) {
        window.Echo.channel('articles')
            .listen('.article.created', (event) => {
                notifications.value.unshift({
                    id: event.id,
                    title: event.title,
                });
            });
    }
});

onUnmounted(() => {
    if (window.Echo) {
        window.Echo.leave('articles');
    }
});
</script>

<template>
    <section class="notifications">
        <div class="notifications-header">
            <span class="notifications-icon">🔔</span>
            <h2>Уведомления о новых новостях</h2>
        </div>

        <p v-if="notifications.length === 0" class="notifications-empty">
            Новых уведомлений пока нет.
        </p>

        <div v-else class="notifications-list">
            <div
                v-for="notification in notifications"
                :key="notification.id"
                class="notification-item"
            >
                <span class="notification-dot"></span>

                <div>
                    <strong>Опубликована новая статья</strong>
                    <p>{{ notification.title }}</p>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.notifications {
    max-width: 880px;
    margin: 28px auto;
    padding: 24px 30px;
    background: #ffffff;
    border: 1px solid #dcebf0;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(30, 87, 112, 0.06);
}

.notifications-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.notifications-header h2 {
    margin: 0;
    color: #245a75;
    font-size: 22px;
}

.notifications-icon {
    font-size: 24px;
}

.notifications-empty {
    margin: 0;
    color: #697f8c;
    font-size: 15px;
}

.notifications-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    background: #f0f8fb;
    border-left: 4px solid #2c85aa;
    border-radius: 8px;
}

.notification-dot {
    width: 9px;
    height: 9px;
    margin-top: 7px;
    background: #2c85aa;
    border-radius: 50%;
    flex-shrink: 0;
}

.notification-item strong {
    color: #245a75;
    font-size: 15px;
}

.notification-item p {
    margin: 6px 0 0;
    color: #456777;
}

@media (max-width: 600px) {
    .notifications {
        margin: 16px;
        padding: 18px;
    }

    .notifications-header h2 {
        font-size: 18px;
    }
}
</style>
