import type { DailyWeatherRecord } from "../weather/api.ts";
import { dailyMeanTemperature, median, mode } from "../weather/stats.ts";
import {
  formatValue,
  precipitationUnits,
  temperatureUnits,
  toDisplayValue,
  type Unit,
  type UnitSystem,
} from "../weather/units.ts";

type Props = {
  records: DailyWeatherRecord[];
  unitSystem: UnitSystem;
};

type Column = {
  label: string;
  unit: Unit;
  metricValue: (record: DailyWeatherRecord) => number | null;
};

export function WeatherTable({ records, unitSystem }: Props) {
  const temperature = temperatureUnits[unitSystem];
  const precipitation = precipitationUnits[unitSystem];

  const columns: Column[] = [
    {
      label: "Min. hőmérséklet",
      unit: temperature,
      metricValue: (r) => r.minTemp,
    },
    {
      label: "Max. hőmérséklet",
      unit: temperature,
      metricValue: (r) => r.maxTemp,
    },
    {
      label: "Átlaghőmérséklet",
      unit: temperature,
      metricValue: (r) => dailyMeanTemperature(r.minTemp, r.maxTemp),
    },
    {
      label: "Csapadék",
      unit: precipitation,
      metricValue: (r) => r.precipitation,
    },
  ];

  const displayValues = columns.map((column) =>
    records.map((record) => {
      const value = column.metricValue(record);
      return value === null ? null : toDisplayValue(value, column.unit);
    }),
  );

  const summaries = [
    { label: "Medián", calculate: median },
    { label: "Módusz", calculate: mode },
  ];

  return (
    <div className="overflow-x-auto rounded-lg border border-slate-200">
      <table className="w-full text-sm">
        <thead className="bg-slate-100 text-left text-slate-600">
          <tr>
            <th className="px-4 py-2 font-semibold">Dátum</th>
            {columns.map((column) => (
              <th
                key={column.label}
                className="px-4 py-2 text-right font-semibold"
              >
                {column.label}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {records.map((record, rowIndex) => (
            <tr
              key={record.date}
              className="border-t border-slate-100 transition-colors duration-150 hover:bg-sky-50"
            >
              <td className="px-4 py-1.5 text-slate-600">
                {formatDate(record.date)}
              </td>
              {columns.map((column, columnIndex) => (
                <td
                  key={column.label}
                  className="px-4 py-1.5 text-right tabular-nums"
                >
                  {formatValue(
                    displayValues[columnIndex][rowIndex],
                    column.unit,
                  )}
                </td>
              ))}
            </tr>
          ))}
        </tbody>
        <tfoot className="border-t-2 border-slate-200 bg-slate-50 font-semibold">
          {summaries.map((summary) => (
            <tr key={summary.label}>
              <td className="px-4 py-2 text-slate-600">{summary.label}</td>
              {columns.map((column, columnIndex) => {
                const values = displayValues[columnIndex].filter(
                  (value): value is number => value !== null,
                );
                return (
                  <td
                    key={column.label}
                    className="px-4 py-2 text-right tabular-nums"
                  >
                    {formatValue(summary.calculate(values), column.unit)}
                  </td>
                );
              })}
            </tr>
          ))}
        </tfoot>
      </table>
    </div>
  );
}

/** Formats an API date (YYYY-MM-DD) the Hungarian way: 2023. 01. 05. */
function formatDate(date: string): string {
  const [year, month, day] = date.split("-");
  return `${year}. ${month}. ${day}.`;
}
