# Weather Report

A fullstack app that shows historical daily weather measurements for Hungarian cities and regions as tables.

## Places

**City**:
A measurement location with an id, a name and exactly one Region. Two cities can share a name (e.g. Szombathely), so the id identifies a city, never the name.
_Avoid_: Town, station, location

**Region**:
A named group of cities (Dunántúl, Közép-Magyarország, Észak és Alföld).
_Avoid_: Area, county, district

## Measurements

**Daily weather record**:
One day's minimum temperature, maximum temperature and precipitation for a City, or the Region average of these for a Region.
_Avoid_: Row, reading, entry

**Daily mean temperature**:
The midpoint of a day's minimum and maximum temperature: (min + max) / 2. Derived, never stored.
_Avoid_: Average temperature, avg temp

**Region average**:
The mean of a measure across all cities of a Region on the same day.
_Avoid_: Regional mean, aggregated data

**Unit system**:
The display units for measurements: metric (°C, mm) or imperial (°F, in). Measurements are always stored in metric.
_Avoid_: Locale, measurement mode
