export type UnitSystem = "metric" | "imperial";

export type Unit = {
  symbol: string;
  decimals: number;
  fromMetric: (value: number) => number;
};

export const temperatureUnits: Record<UnitSystem, Unit> = {
  metric: { symbol: "°C", decimals: 1, fromMetric: (c) => c },
  imperial: { symbol: "°F", decimals: 1, fromMetric: (c) => (c * 9) / 5 + 32 },
};

export const precipitationUnits: Record<UnitSystem, Unit> = {
  metric: { symbol: "mm", decimals: 1, fromMetric: (mm) => mm },
  imperial: { symbol: "in", decimals: 2, fromMetric: (mm) => mm / 25.4 },
};

export function toDisplayValue(value: number, unit: Unit): number {
  return Number(unit.fromMetric(value).toFixed(unit.decimals));
}

export function formatValue(value: number | null, unit: Unit): string {
  if (value === null) {
    return "–";
  }

  const number = new Intl.NumberFormat("hu-HU", {
    minimumFractionDigits: unit.decimals,
    maximumFractionDigits: unit.decimals,
  }).format(value);

  return `${number} ${unit.symbol}`;
}
