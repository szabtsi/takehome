import { format } from "date-fns";

export function formatPeriod(fromDate: Date, toDate: Date): string {
  return `${format(fromDate, "yyyy. MM. dd.")} – ${format(toDate, "yyyy. MM. dd.")}`;
}
