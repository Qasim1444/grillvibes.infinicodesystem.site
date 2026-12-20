import { t as _plugin_vue_export_helper_default } from "./_plugin-vue_export-helper-BOaGB7Aw.js";
import { computed, mergeProps, ref, unref, useId, useSSRContext } from "vue";
import { ssrIncludeBooleanAttr, ssrInterpolate, ssrRenderAttr, ssrRenderAttrs, ssrRenderClass, ssrRenderList } from "vue/server-renderer";
//#region resources/js/components/ui/SearchSelect.vue
var _sfc_main = {
	__name: "SearchSelect",
	__ssrInlineRender: true,
	props: {
		modelValue: [String, Number],
		disabled: {
			type: Boolean,
			default: false
		},
		label: String,
		options: {
			type: Array,
			default: () => []
		},
		placeholder: {
			type: String,
			default: "Search and select..."
		},
		error: String,
		fallbackLabel: {
			type: String,
			default: ""
		}
	},
	emits: ["update:modelValue"],
	setup(__props, { emit: __emit }) {
		const props = __props;
		const id = useId();
		const open = ref(false);
		const query = ref("");
		const active = ref(0);
		const selectedLabel = computed(() => props.options.find((o) => String(o.value) === String(props.modelValue))?.label ?? props.fallbackLabel);
		const filtered = computed(() => props.options.filter((o) => String(o.label).toLowerCase().includes(query.value.toLowerCase().trim())));
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<div${ssrRenderAttrs(mergeProps({ class: ["ui-field", { "ui-field--error": __props.error }] }, _attrs))} data-v-95a399d7><label class="ui-label"${ssrRenderAttr("for", unref(id))} data-v-95a399d7>${ssrInterpolate(__props.label)}</label><div class="search-select" data-v-95a399d7><input${ssrRenderAttr("id", unref(id))} class="ui-input" role="combobox" autocomplete="off"${ssrIncludeBooleanAttr(__props.disabled) ? " disabled" : ""}${ssrRenderAttr("aria-expanded", open.value)}${ssrRenderAttr("aria-controls", unref(id) + "-options")}${ssrRenderAttr("value", open.value ? query.value : selectedLabel.value)}${ssrRenderAttr("placeholder", __props.placeholder)} data-v-95a399d7>`);
			if (open.value) {
				_push(`<div${ssrRenderAttr("id", unref(id) + "-options")} class="search-select__options" role="listbox" data-v-95a399d7><!--[-->`);
				ssrRenderList(filtered.value, (option, index) => {
					_push(`<button type="button" role="option"${ssrRenderAttr("aria-selected", String(option.value) === String(__props.modelValue))} class="${ssrRenderClass({ active: index === active.value })}" data-v-95a399d7>${ssrInterpolate(option.label)}</button>`);
				});
				_push(`<!--]-->`);
				if (!filtered.value.length) _push(`<span data-v-95a399d7>No results found</span>`);
				else _push(`<!---->`);
				_push(`</div>`);
			} else _push(`<!---->`);
			_push(`</div>`);
			if (__props.error) _push(`<p class="ui-field__error" data-v-95a399d7>${ssrInterpolate(__props.error)}</p>`);
			else _push(`<!---->`);
			_push(`</div>`);
		};
	}
};
var _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/ui/SearchSelect.vue");
	return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
var SearchSelect_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main, [["__scopeId", "data-v-95a399d7"]]);
//#endregion
export { SearchSelect_default as t };
