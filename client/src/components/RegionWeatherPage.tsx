import { useState } from "react";
import { fetchRegionWeather } from "../weather/api.ts";
import type { UnitSystem } from "../weather/units.ts";
import { formatPeriod } from "../weather/period.ts";
import { fieldClassName } from "./styles.ts";
import { WeatherQueryPanel } from "./WeatherQueryPanel.tsx";

type Props = {
  regions: string[];
  unitSystem: UnitSystem;
};

export function RegionWeatherPage({ regions, unitSystem }: Props) {
  const [region, setRegion] = useState<string | null>(regions[0] ?? null);

  const selector = (
    <label className="flex flex-col gap-1 text-sm font-medium text-slate-600">
      Régió
      <select
        value={region ?? ""}
        onChange={(e) => setRegion(e.target.value)}
        className={fieldClassName}
      >
        {regions.map((r) => (
          <option key={r} value={r}>
            {r}
          </option>
        ))}
      </select>
    </label>
  );

  return (
    <WeatherQueryPanel
      selector={selector}
      unitSystem={unitSystem}
      loadReport={(fromDate, toDate) => {
        if (region === null) {
          return null;
        }
        return fetchRegionWeather(region, fromDate, toDate).then((records) => ({
          title: `${region} városainak átlaga, ${formatPeriod(fromDate, toDate)}`,
          records,
        }));
      }}
    />
  );
}
