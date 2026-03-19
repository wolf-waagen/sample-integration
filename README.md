# Wolf-Waagen Sample API Integration

This project provides a minimalistic example of how to integrate the Wolf-Waagen API into your own application. It 
assumes that you have an API key for the public Wolf-Waagen API and that you want to export scale and sensor data for 
processing outside the Wolf-Waagen platform.

For a Swagger documentation of the API, please visit https://app.wolf-waagen.com/api/documentation (requires application 
access).

This sample integration will use the `/api/v1/user/scale` and `/api/v1/user/scale/export` endpoints to a/ list all scales
accessible to the user and b/ export the scale data for a specific time range and granularity. The data is exported in
CSV or JSON format for further processing.

## Requirements

The code has been tested against PHP 8 with `ext-curl`.

The project expects a `.env` file with at least the following variables:
``` 
API_KEY=xyz
```

## Getting Started

1. Run `composer install` in the project root directory to install the dependencies.
2. Adjust export settings, e.g., `time_start`, `time_end`, `time_resolution`, and `format` in `src/export.php`.
3. Run `composer run export` to export data for all scales that your API key has access to.
4. Find the exported data in `export/`. One file per scale is created.

