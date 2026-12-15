//#region resources/js/utils/measurementUnits.js
var UNIT_FAMILIES = {
	kg: {
		family: "mass",
		factor: 1e3
	},
	g: {
		family: "mass",
		factor: 1
	},
	mg: {
		family: "mass",
		factor: .001
	},
	litre: {
		family: "volume",
		factor: 1e3
	},
	liter: {
		family: "volume",
		factor: 1e3
	},
	l: {
		family: "volume",
		factor: 1e3
	},
	ml: {
		family: "volume",
		factor: 1
	},
	pcs: {
		family: "count",
		factor: 1
	},
	pc: {
		family: "count",
		factor: 1
	},
	piece: {
		family: "count",
		factor: 1
	},
	unit: {
		family: "count",
		factor: 1
	},
	dozen: {
		family: "count",
		factor: 12
	}
};
var OPTIONS = {
	mass: [
		"kg",
		"g",
		"mg"
	],
	volume: ["litre", "ml"],
	count: ["pcs", "dozen"]
};
var normalize = (unit) => String(unit || "").trim().toLowerCase();
function costUnitOptions(stockUnit) {
	const unit = normalize(stockUnit);
	const family = UNIT_FAMILIES[unit]?.family;
	return family ? OPTIONS[family] : unit ? [stockUnit] : [];
}
/** Price per selected cost unit, converted to price per ingredient stock unit. */
function costPerStockUnit(price, costUnit, stockUnit) {
	const cost = Number(price) || 0;
	const costKey = normalize(costUnit);
	const stockKey = normalize(stockUnit);
	const costMeta = UNIT_FAMILIES[costKey];
	const stockMeta = UNIT_FAMILIES[stockKey];
	if (!costMeta || !stockMeta) return costKey === stockKey ? cost : 0;
	if (costMeta.family !== stockMeta.family) return 0;
	return cost / (costMeta.factor / stockMeta.factor);
}
//#endregion
export { costUnitOptions as n, costPerStockUnit as t };
