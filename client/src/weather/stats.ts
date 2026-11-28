export function median(values: number[]): number | null {
  if (values.length === 0) {
    return null;
  }

  const sorted = [...values].sort((a, b) => a - b);
  const middle = Math.floor(sorted.length / 2);

  return sorted.length % 2 === 0
    ? (sorted[middle - 1] + sorted[middle]) / 2
    : sorted[middle];
}

export function mode(values: number[]): number | null {
  const counts = new Map<number, number>();

  for (const value of values) {
    counts.set(value, (counts.get(value) ?? 0) + 1);
  }

  let result: number | null = null;
  let bestCount = 0;

  for (const value of values) {
    const count = counts.get(value) ?? 0;

    if (count > bestCount) {
      bestCount = count;
      result = value;
    }
  }

  return result;
}

export function dailyMeanTemperature(
  minTemp: number | null,
  maxTemp: number | null,
): number | null {
  if (minTemp === null || maxTemp === null) {
    return null;
  }

  return (minTemp + maxTemp) / 2;
}
