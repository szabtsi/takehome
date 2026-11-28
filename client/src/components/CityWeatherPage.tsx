import { useState } from "react";
import { fetchCityWeather, type City } from "../weather/api.ts";
import type { UnitSystem } from "../weather/units.ts";
import { formatPeriod } from "../weather/period.ts";
import { fieldClassName } from "./styles.ts";
import { WeatherQueryPanel } from "./WeatherQueryPanel.tsx";

type Props = {
  cities: City[];
  regions: string[];
  unitSystem: UnitSystem;
};

export function CityWeatherPage({ cities, regions, unitSystem }: Props) {
  const [cityId, setCityId] = useState<number | null>(cities[0]?.id ?? null);

  const selector = (
    <label className="flex flex-col gap-1 text-sm font-medium text-slate-600">
      Város
      <select
        value={cityId ?? ""}
        onChange={(e) => setCityId(Number(e.target.value))}
        className={fieldClassName}
      >
        {regions.map((region) => (
          <optgroup key={region} label={region}>
            {cities
              .filter((city) => city.region === region)
              .map((city) => (
                <option key={city.id} value={city.id}>
                  {city.name}
                </option>
              ))}
          </optgroup>
        ))}
      </select>
    </label>
  );

  return (
    <WeatherQueryPanel
      selector={selector}
      unitSystem={unitSystem}
      loadReport={(fromDate, toDate) => {
        const city = cities.find((c) => c.id === cityId);
        if (city === undefined) {
          return null;
        }
        return fetchCityWeather(city.id, fromDate, toDate).then((records) => ({
          title: `${city.name} (${city.region}), ${formatPeriod(fromDate, toDate)}`,
          records,
        }));
      }}
    />
  );
}
