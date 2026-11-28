import { format } from "date-fns";

export type City = {
  id: number;
  name: string;
  region: string;
};

export type DailyWeatherRecord = {
  date: string;
  minTemp: number | null;
  maxTemp: number | null;
  precipitation: number | null;
};

const baseUrl = import.meta.env.VITE_API_URL;

export function fetchCities(): Promise<City[]> {
  return getJson<City[]>("/cities");
}

export function fetchCityWeather(
  cityId: number,
  fromDate: Date,
  toDate: Date,
): Promise<DailyWeatherRecord[]> {
  return getJson<DailyWeatherRecord[]>("/weather/city", {
    cityId: String(cityId),
    ...toDateParams(fromDate, toDate),
  });
}

export function fetchRegionWeather(
  region: string,
  fromDate: Date,
  toDate: Date,
): Promise<DailyWeatherRecord[]> {
  return getJson<DailyWeatherRecord[]>("/weather/region", {
    region,
    ...toDateParams(fromDate, toDate),
  });
}

function toDateParams(fromDate: Date, toDate: Date): Record<string, string> {
  return {
    fromDate: format(fromDate, "yyyy-MM-dd"),
    toDate: format(toDate, "yyyy-MM-dd"),
  };
}

async function getJson<T>(
  path: string,
  params: Record<string, string> = {},
): Promise<T> {
  const query = new URLSearchParams(params).toString();
  const url = `${baseUrl}${path}${query ? `?${query}` : ""}`;

  let res: Response;

  try {
    res = await fetch(url);
  } catch {
    throw new Error("A szerver nem érhető el.");
  }

  if (!res.ok) {
    throw new Error(await readErrorMessage(res));
  }

  return (await res.json()) as T;
}

async function readErrorMessage(res: Response): Promise<string> {
  try {
    const body = (await res.json()) as { error?: unknown };

    if (typeof body.error === "string") {
      return body.error;
    }
  } catch {
    return `Hiba történt a lekérdezés során.`;
  }

  return `Hiba történt a lekérdezés során (HTTP ${res.status}).`;
}
