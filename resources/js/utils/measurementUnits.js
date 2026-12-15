const UNIT_FAMILIES = {
  kg: { family: 'mass', factor: 1000 },
  g: { family: 'mass', factor: 1 },
  mg: { family: 'mass', factor: 0.001 },
  litre: { family: 'volume', factor: 1000 },
  liter: { family: 'volume', factor: 1000 },
  l: { family: 'volume', factor: 1000 },
  ml: { family: 'volume', factor: 1 },
  pcs: { family: 'count', factor: 1 },
  pc: { family: 'count', factor: 1 },
  piece: { family: 'count', factor: 1 },
  unit: { family: 'count', factor: 1 },
  dozen: { family: 'count', factor: 12 },
};

const OPTIONS = {
  mass: ['kg', 'g', 'mg'],
  volume: ['litre', 'ml'],
  count: ['pcs', 'dozen'],
};

const normalize = unit => String(unit || '').trim().toLowerCase();

export function costUnitOptions(stockUnit) {
  const unit = normalize(stockUnit);
  const family = UNIT_FAMILIES[unit]?.family;
  return family ? OPTIONS[family] : (unit ? [stockUnit] : []);
}

/** Price per selected cost unit, converted to price per ingredient stock unit. */
export function costPerStockUnit(price, costUnit, stockUnit) {
  const cost = Number(price) || 0;
  const costKey = normalize(costUnit);
  const stockKey = normalize(stockUnit);
  const costMeta = UNIT_FAMILIES[costKey];
  const stockMeta = UNIT_FAMILIES[stockKey];

  if (!costMeta || !stockMeta) return costKey === stockKey ? cost : 0;
  if (costMeta.family !== stockMeta.family) return 0;

  return cost / (costMeta.factor / stockMeta.factor);
}
