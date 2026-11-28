import { useEffect, useState } from "react";
import { CityWeatherPage } from "./components/CityWeatherPage.tsx";
import { RegionWeatherPage } from "./components/RegionWeatherPage.tsx";
import { fetchCities, type City } from "./weather/api.ts";
import type { UnitSystem } from "./weather/units.ts";

type Tab = "city" | "region";

const tabs: { id: Tab; label: string }[] = [
  { id: "city", label: "Város" },
  { id: "region", label: "Régió" },
];

const unitSystems: { id: UnitSystem; label: string }[] = [
  { id: "metric", label: "°C, mm" },
  { id: "imperial", label: "°F, in" },
];

export function App() {
  const [activeTab, setActiveTab] = useState<Tab>("city");
  const [unitSystem, setUnitSystem] = useState<UnitSystem>("metric");
  const [cities, setCities] = useState<City[] | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    fetchCities()
      .then(setCities)
      .catch((e: unknown) =>
        setError(e instanceof Error ? e.message : String(e)),
      );
  }, []);

  const regions = cities ? [...new Set(cities.map((city) => city.region))] : [];

  return (
    <div className="min-h-screen bg-slate-50 text-slate-800">
      <div className="mx-auto flex max-w-5xl flex-col gap-6 px-4 py-8">
        <header className="flex flex-wrap items-center justify-between gap-4">
          <h1 className="text-2xl font-bold">Időjárás kimutatás</h1>
          <div className="flex rounded-md border border-slate-300 bg-white p-0.5 text-sm">
            {unitSystems.map((option) => (
              <button
                key={option.id}
                type="button"
                onClick={() => setUnitSystem(option.id)}
                className={`rounded px-3 py-1 transition-colors duration-150 ${
                  unitSystem === option.id
                    ? "bg-sky-100 font-semibold text-sky-800"
                    : "text-slate-600 hover:bg-slate-100"
                }`}
              >
                {option.label}
              </button>
            ))}
          </div>
        </header>

        <main className="rounded-lg border border-slate-200 bg-white shadow-sm">
          <nav className="flex border-b border-slate-200">
            {tabs.map((tab) => (
              <button
                key={tab.id}
                type="button"
                onClick={() => setActiveTab(tab.id)}
                className={`-mb-px border-b-2 px-6 py-3 font-medium transition-colors duration-150 ${
                  activeTab === tab.id
                    ? "border-sky-500 text-sky-700"
                    : "border-transparent text-slate-500 hover:text-slate-800"
                }`}
              >
                {tab.label}
              </button>
            ))}
          </nav>

          <div className="p-6">
            {error && (
              <div className="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                A városok betöltése sikertelen: {error}
              </div>
            )}
            {!error && cities === null && (
              <p className="text-slate-500">Betöltés…</p>
            )}
            {cities && (
              <>
                <div hidden={activeTab !== "city"}>
                  <CityWeatherPage
                    cities={cities}
                    regions={regions}
                    unitSystem={unitSystem}
                  />
                </div>
                <div hidden={activeTab !== "region"}>
                  <RegionWeatherPage
                    regions={regions}
                    unitSystem={unitSystem}
                  />
                </div>
              </>
            )}
          </div>
        </main>
      </div>
    </div>
  );
}
