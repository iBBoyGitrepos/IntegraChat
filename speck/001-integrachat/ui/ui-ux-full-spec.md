# UI / UX Final Specification — IntegraChat

This document defines all SaaS pages, layouts, navigation structure, and user experience flows for IntegraChat.

The UI must be:

* Modern SaaS quality
* Clean & minimal
* Green-tech brand identity
* Light & Dark theme ready
* Smooth & animated
* Inspired by WhatsApp Web, Discord, Email dashboards

====================================================================

# 1. Public (Unauthenticated) Pages

These pages are visible ONLY when user is NOT logged in.

## 1.1 Home (Landing Page)

Purpose: Convert visitors into users.

Sections:

* Hero section (Headline + short paragraph)
* CTA buttons: [Login] [Sign Up]
* Features section (AI, WhatsApp integration, Structured data)
* How it works (3 steps)
* Pricing preview
* Footer (Privacy, Terms, Contact)

Style:

* Clean white / soft gradient background
* Green CTA buttons
* Glass panels for feature cards

## 1.2 About Page

Basic content only (can expand later):

* Mission statement
* Vision
* Short description of platform
* CTA: Start Now

## 1.3 Legal Pages

Basic structured content (simple text layout):

* Privacy Policy
* Terms of Service
* User Data Deletion

Layout:

* Centered readable width
* Clear headings
* Simple typography

## 1.4 Subscriptions & Plans

3–4 pricing cards:

Each card contains:

* Plan name
* Monthly price
* Bullet features
* AI usage limits
* WhatsApp limits
* CTA: [Subscribe Now]

Highlighted “Most Popular” plan with green glow border.

====================================================================

# 2. Authentication Screens

## 2.1 Create Account Page

Full screen layout:

* Left side: Cover image / gradient with heading & short pitch
* Right side: Registration form

Fields:

* Username
* Email
* Password
* Confirm password
* Create Account button

## 2.2 Login Page

Minimal centered card:

Fields:

* Username or Email
* Password
* Login button

Features:

* Error alert box with icon
* Remember me (optional)
* Forgot password (future)

====================================================================

# 3. Startup Configuration Flow

Shown after first login only.

Progress bar steps (top horizontal flow):

[About You] → [Meta Account Setup] → [Create Data Fields] → [AI Customization] → [Confirm & Overview]

UX:

* Each step scrolls smoothly to next
* Step indicator highlights active stage
* Cannot skip required steps
* Optional steps allowed to skip

====================================================================

# 4. Main App Layout (Authenticated Users)

3 Column Core Layout:

1. Sidebar (Navigation)
2. Conversation List Panel
3. Chat View Panel

Optional:
4. Right Slide Panel (Chat Details)

====================================================================

# 5. Sidebar Navigation

Main Links:

* Overview (Dashboard)
* Chats / Inbox
* Customers Structure Data
* Custom Data Fields
* AI Customization
* Meta WhatsApp Configuration
* Subscriptions & Plans
* Notifications
* Settings

Legal:

* Privacy Policy
* Terms of Service
* User Data Deletion

Behavior:

* Icons + labels
* Hover glow
* Active green highlight
* Collapsible sidebar

====================================================================

# 6. Overview (Dashboard)

Components:

* Statistic cards:

  * Total Customers
  * Total Conversations
  * Data Entries
  * AI Usage

* Graphs (messages over time)

* Recent conversations preview

Cards style:

* Soft glass surface
* Subtle shadow
* Green accent line

====================================================================

# 7. Chats / Inbox

## Conversation List Panel

Features:

* Search bar (blur input)
* Filter tabs:

  * All
  * Open
  * Waiting
  * Drafts
  * Favorites
  * Trash

Conversation Item:

* Profile thumbnail (random soft color if no image)
* Customer name
* Last message preview
* Status tag
* Unread count badge
* Favorite/star icon

Each profile color auto-generated from preset palette.

## Chat View Panel

Top Header:

* Customer name
* Status
* Action buttons

Message Area:

* WhatsApp-style bubbles
* Smooth fade-in animation
* Date separators

Input Area:

* Attachment button (📎)
* Voice message button
* Text input (rounded glass style)
* Send button (green)

## Chat Details Panel (Right Slide Panel)

Opens from right side.

Centered profile image in circle.

Details:

* Full name
* Phone number
* Tags
* Custom field values
* Conversation status
* Created date

Scrollable layout.

====================================================================

# 8. Customers Structure Data

Tabs:

* Requirements / Items
* Users

View Options:

* Grid view
* List view

Data Table:

* Rows from DB
* Edit button
* Delete button
* Status toggle

Large structured form layout for editing.

====================================================================

# 9. Custom Data Fields

Big structured form page.

Features:

* Add new field button
* Field type selector
* Required toggle
* Validation rules input
* Drag & reorder

Display like modern form builder.

====================================================================

# 10. AI Customization

Tabs:

* Personality
* Roles
* Rules
* Boundaries
* Message Templates

Layout:

* Large textarea inputs
* Toggle AI enable
* Template management table
* Save configuration button

Design:

* Clean, organized, professional

====================================================================

# 11. Meta WhatsApp Configuration

Large form layout.

Tabs (if needed):

* API Credentials
* Webhook Settings
* Phone Numbers

Big input fields with helper text.

====================================================================

# 12. Notifications Page

Basic layout:

* List of notifications
* Read/unread status
* Filter by type

Future expandable.

====================================================================

# 13. Settings Page

Sections:

* Account settings
* Password change
* Theme toggle (Light/Dark)
* Language (future)
* Delete account

Simple structured form layout.

====================================================================

# 14. Themes & Effects

Light Theme:

* Soft white backgrounds
* Light gray surfaces
* Green accents

Dark Theme:

* Deep graphite background
* Neon green highlights
* Soft glow effects

Effects:

* Hover elevation
* Active glow borders
* Blur glass panels
* Smooth 200ms animations

====================================================================

# UI / UX Principles

* Clean like WhatsApp Web
* Structured like Email dashboards
* Modern like Discord
* Green-tech premium SaaS
* Minimal but powerful
* Scalable for enterprise

====================================================================

End of UI / UX Specification.
