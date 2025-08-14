<template>
    <div>
        <h3 class="text-lg font-medium text-gray-900">Post Conditions</h3>
        <div class="mt-4 space-y-4">
            <div v-for="(condition, index) in conditions" :key="index" class="flex items-center space-x-4">
                <div class="flex-1">
                    <select v-model="condition.metric" class="w-full form-select">
                        <option value="likes">Likes</option>
                        <option value="comments">Comments</option>
                        <option value="shares">Shares</option>
                    </select>
                </div>
                <div class="flex-1">
                    <select v-model="condition.operator" class="w-full form-select">
                        <option value=">=">>=</option>
                        <option value="<="><=</option>
                        <option value="==">==</option>
                    </select>
                </div>
                <div class="flex-1">
                    <input v-model="condition.value" type="number" class="w-full form-input" />
                </div>
                <div class="flex-1">
                    <input v-model="condition.comment_text" type="text" class="w-full form-input" />
                </div>
                <div>
                    <button @click="removeCondition(index)" class="text-red-500 hover:text-red-700">
                        Remove
                    </button>
                </div>
            </div>
            <div>
                <button @click="addCondition" class="text-indigo-600 hover:text-indigo-900">
                    Add Condition
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        postId: {
            type: Number,
            required: true,
        },
        initialConditions: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            conditions: this.initialConditions,
        };
    },
    methods: {
        addCondition() {
            this.conditions.push({
                metric: 'likes',
                operator: '>=',
                value: 100,
                comment_text: '',
            });
        },
        removeCondition(index) {
            this.conditions.splice(index, 1);
        },
    },
    watch: {
        conditions: {
            deep: true,
            handler(newVal) {
                this.$emit('change', newVal);
            },
        },
    },
};
</script>
