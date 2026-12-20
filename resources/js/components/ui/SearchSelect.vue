<template>
  <div class="ui-field" :class="{ 'ui-field--error': error }" @focusout="onFocusOut">
    <label class="ui-label" :for="id">{{ label }}</label>
    <div class="search-select">
      <input :id="id" class="ui-input" role="combobox" autocomplete="off"
        :disabled="disabled" :aria-expanded="open" :aria-controls="id + '-options'" :value="open ? query : selectedLabel"
        :placeholder="placeholder" @focus="show" @click="show" @input="search"
        @keydown.down.prevent="move(1)" @keydown.up.prevent="move(-1)"
        @keydown.enter.prevent="chooseActive" @keydown.esc.stop="close" />
      <div v-if="open" :id="id + '-options'" class="search-select__options" role="listbox">
        <button v-for="(option, index) in filtered" :key="option.value" type="button"
          role="option" :aria-selected="String(option.value) === String(modelValue)"
          :class="{ active: index === active }" @mousedown.prevent @click="choose(option)">
          {{ option.label }}
        </button>
        <span v-if="!filtered.length">No results found</span>
      </div>
    </div>
    <p v-if="error" class="ui-field__error">{{ error }}</p>
  </div>
</template>

<script setup>
import { computed, ref, useId } from "vue";

const props = defineProps({
  modelValue: [String, Number],
  disabled: { type: Boolean, default: false },
  label: String,
  options: { type: Array, default: () => [] },
  placeholder: { type: String, default: "Search and select..." },
  error: String,
  fallbackLabel: { type: String, default: "" },
});
const emit = defineEmits(["update:modelValue"]);
const id = useId();
const open = ref(false);
const query = ref("");
const active = ref(0);
const selectedLabel = computed(() => props.options.find(o => String(o.value) === String(props.modelValue))?.label ?? props.fallbackLabel);
const filtered = computed(() => props.options.filter(o => String(o.label).toLowerCase().includes(query.value.toLowerCase().trim())));
function show() {
  if (!open.value) {
    query.value = "";
    active.value = 0;
    open.value = true;
  }
}
function search(event) {
  query.value = event.target.value;
  active.value = 0;
  open.value = true;
}
function close() { open.value = false; }
function choose(option) {
  emit("update:modelValue", option.value);
  close();
}
function move(direction) {
  show();
  active.value = Math.max(0, Math.min(filtered.value.length - 1, active.value + direction));
}
function chooseActive() {
  if (open.value && filtered.value[active.value]) choose(filtered.value[active.value]);
  else show();
}
function onFocusOut(event) {
  if (!event.currentTarget.contains(event.relatedTarget)) close();
}
</script>

<style scoped>
.search-select { position: relative; }
.search-select__options {
  position: absolute; top: 100%; left: 0; right: 0; z-index: 20;
  max-height: 200px; overflow-y: auto; background: var(--surface, white);
  color: #222; border: 1px solid #ccc; border-radius: 6px; padding: 4px;
  box-shadow: 0 4px 12px #0002;
}
.search-select__options button {
  display: block; width: 100%; text-align: left; padding: 8px;
  background: transparent; border: 0; cursor: pointer; color: inherit;
}
.search-select__options button:hover, .search-select__options button.active { background: #e8eef7; }
</style>
