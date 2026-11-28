import { useState, type ReactNode } from "react";
import DatePicker, { registerLocale } from "react-datepicker";
import { hu } from "date-fns/locale/hu";
import "react-datepicker/dist/react-datepicker.css";
import type { DailyWeatherRecord } from "../weather/api.ts";
import type { UnitSystem } from "../weather/units.ts";
import { fieldClassName } from "./styles.ts";
import { WeatherTable } from "./WeatherTable.tsx";

registerLocale("hu", hu);

export type WeatherReport = {
  title: string;
  records: DailyWeatherRecord[];
};

type Props = {
  /** The city or region picker, rendered before the date fields. */
  selector: ReactNode;
  /** Returns null when the selection is incomplete. */
  loadReport: (fromDate: Date, toDate: Date) => Promise<WeatherReport> | null;
  unitSystem: UnitSystem;
};

/** Date range fields, the query button and the resulting table. */
export function WeatherQueryPanel({ selector, loadReport, unitSystem }: Props) {
  const [fromDate, setFromDate] = useState<Date | null>(new Date(2023, 0, 1));
  const [toDate, setToDate] = useState<Date | null>(new Date(2023, 0, 31));
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [report, setReport] = useState<WeatherReport | null>(null);

  const onSubmit = async () => {
    if (fromDate === null || toDate === null) {
      setError("A kezdő és a záró dátum megadása kötelező.");
      return;
    }
    if (fromDate > toDate) {
      setError("A kezdő dátum nem lehet későbbi a záró dátumnál.");
      return;
    }
    const request = loadReport(fromDate, toDate);
    if (request === null) {
      setError("Válassz a listából!");
      return;
    }

    setError(null);
    setIsLoading(true);
    try {
      setReport(await request);
    } catch (e) {
      setReport(null);
      setError(e instanceof Error ? e.message : String(e));
    } finally {
      setIsLoading(false);
    }
  };

  return (
    <div className="flex flex-col gap-6">
      <form
        className="grid gap-4 sm:grid-cols-[2fr_1fr_1fr_auto] sm:items-end"
        onSubmit={(e) => {
          e.preventDefault();
          void onSubmit();
        }}
      >
        {selector}
        <DateField
          label="Kezdő dátum"
          value={fromDate}
          onChange={setFromDate}
        />
        <DateField label="Záró dátum" value={toDate} onChange={setToDate} />
        <button
          type="submit"
          disabled={isLoading}
          className="rounded-md bg-sky-500 px-5 py-2 font-semibold text-white transition-colors duration-150 hover:bg-sky-600 disabled:cursor-wait disabled:bg-sky-300"
        >
          {isLoading ? "Betöltés…" : "Lekérdezés"}
        </button>
      </form>

      {error && (
        <div className="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-700">
          {error}
        </div>
      )}

      {report &&
        (report.records.length === 0 ? (
          <p className="text-slate-500">Nincs adat a megadott időszakra.</p>
        ) : (
          <section className="flex flex-col gap-2">
            <h2 className="font-semibold text-slate-700">{report.title}</h2>
            <WeatherTable records={report.records} unitSystem={unitSystem} />
          </section>
        ))}
    </div>
  );
}

type DateFieldProps = {
  label: string;
  value: Date | null;
  onChange: (date: Date | null) => void;
};

function DateField({ label, value, onChange }: DateFieldProps) {
  return (
    <label className="flex flex-col gap-1 text-sm font-medium text-slate-600">
      {label}
      <DatePicker
        selected={value}
        onChange={onChange}
        locale="hu"
        dateFormat="yyyy. MM. dd."
        showMonthDropdown
        showYearDropdown
        dropdownMode="select"
        className={fieldClassName}
        wrapperClassName="w-full"
      />
    </label>
  );
}
