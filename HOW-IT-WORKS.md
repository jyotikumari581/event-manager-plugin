# Event Manager Plugin - How It Works

## 1. Plugin Activation
- Install and activate the plugin from WordPress admin.
- A new menu called "Events" will appear in the dashboard.

---

## 2. Creating an Event
- Go to: Events → Add New
- Enter:
  - Title
  - Description
  - Event Date
  - Location
- Publish the event

---

## 3. Event Management (Admin Side)
- All events are listed under "Events"
- Custom columns display:
  - Event Date
  - Location

---

## 4. Frontend Display

### Archive Page
- URL: /events
- Displays all events in a list format

### Single Event Page
- Click on any event to view details:
  - Title
  - Date
  - Location
  - Description

---

## 5. RSVP Functionality
- Users can click the RSVP button on the event page
- This confirms their attendance
- RSVP count is stored in the database and updated on each click

---

## 6. Shortcode Usage
- Use shortcode in any page:

  [events_list]

- Displays event list with:
  - Search
  - Filter by type
  - Filter by date range

---

## 7. Search and Filtering
- Users can:
  - Search events by keyword
  - Filter by event type
  - Filter by date range

---

## 8. Email Notifications
- When a new event is published:
  - Email is sent to admin email

---

## 9. REST API Access
- Events can be accessed via API:

  /wp-json/event/v1/events

- Returns event data in JSON format

---

## 10. Translation Support
- Plugin is translation-ready using WordPress i18n functions
- Translation files are located in the /languages folder

---

## 11. Performance Optimization
- Basic caching is implemented using WordPress transients
- Cache is cleared when events are updated

---

## 12. Testing
- A basic unit test is included to verify event creation
- Located in /tests folder

---

## Summary
This plugin provides a complete event management system including:
- Admin event creation
- Frontend display
- RSVP handling
- Filtering and search
- API access
- Translation support