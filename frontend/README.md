# Service Booking Frontend (Angular)

Minimal Angular UI for:
- listing published services
- creating booking requests
- viewing booking status

## Requirements
- Node.js 20+
- npm

## Setup
1. Install dependencies:
   - `npm install`
2. Start app:
   - `npm start`
3. Open:
   - `http://localhost:4200`

## API Configuration
The app calls `http://localhost:8000/api` directly from `src/app/app.component.ts`.

Make sure the Laravel backend is running before using the UI.
