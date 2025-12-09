# Requirements Document

## Introduction

This feature transforms the existing Shortcuts system into a Contexts/Topics system (similar to hashtags). The core functionality remains the same in the backend (database tables, model names), but the presentation layer will be updated to reflect the new concept. Instead of shortcuts with download links, users will create contexts/topics that contain related tweets. Each context will have a dedicated page showing all tweets within that topic, along with external comments on the context itself.

## Glossary

- **Context**: A topic or subject area (previously called "Shortcut") that groups related tweets, similar to a hashtag
- **Tweet**: A user-generated post that must belong to a specific context
- **External Comment**: A comment made directly on a context/topic (not on individual tweets)
- **System**: The Laravel-based shortcuts application
- **User**: An authenticated person who can create contexts and tweets
- **Backend**: Database tables, models, and controllers (keeps "shortcut" naming)
- **Frontend**: Views and user-facing text (displays "سياق" - context in Arabic)

## Requirements

### Requirement 1

**User Story:** As a user, I want to create a context/topic instead of a shortcut, so that I can organize tweets around specific subjects.

#### Acceptance Criteria

1. WHEN a user accesses the creation form THEN the System SHALL display fields for context title, description, icon, and color (removing the URL field)
2. WHEN a user submits a new context THEN the System SHALL store it in the shortcuts table with user_id
3. WHEN displaying contexts THEN the System SHALL show "سياق" (context) instead of "اختصار" (shortcut) in all Arabic views
4. WHERE the interface language is Arabic THEN the System SHALL use "سياق" terminology consistently
5. WHEN a context is created THEN the System SHALL validate that title and body fields are not empty

### Requirement 2

**User Story:** As a user, I want to view a context page with all related tweets, so that I can see all discussions within that topic.

#### Acceptance Criteria

1. WHEN a user clicks on a context THEN the System SHALL navigate to the context page showing all tweets belonging to that context
2. WHEN displaying the context page THEN the System SHALL show the context title, description, icon, and color at the top
3. WHEN displaying the context page THEN the System SHALL list all tweets that belong to this context
4. WHEN no tweets exist in a context THEN the System SHALL display an appropriate empty state message
5. WHEN displaying tweets in a context THEN the System SHALL show them in reverse chronological order

### Requirement 3

**User Story:** As a user, I want to add external comments on a context, so that I can discuss the topic itself rather than individual tweets.

#### Acceptance Criteria

1. WHEN viewing a context page THEN the System SHALL display existing external comments on that context
2. WHEN a user submits a comment on a context THEN the System SHALL store it linked to the context (shortcut_id)
3. WHEN displaying external comments THEN the System SHALL show commenter name, comment text, and timestamp
4. WHEN a user owns a comment THEN the System SHALL provide edit and delete options
5. WHEN external comments are displayed THEN the System SHALL separate them visually from tweet discussions

### Requirement 4

**User Story:** As a user, I want all tweets to belong to a context, so that content is organized by topic.

#### Acceptance Criteria

1. WHEN creating a tweet THEN the System SHALL require selection of a context (shortcut_id as foreign key)
2. WHEN a user attempts to create a tweet without a context THEN the System SHALL prevent submission and display an error message
3. WHEN displaying a tweet THEN the System SHALL show which context it belongs to
4. WHEN a context is deleted THEN the System SHALL handle associated tweets according to cascade rules
5. WHEN listing tweets THEN the System SHALL allow filtering by context

### Requirement 5

**User Story:** As a user, I want the interface to reflect the context terminology, so that the purpose is clear.

#### Acceptance Criteria

1. WHEN viewing any page with shortcuts THEN the System SHALL display "سياق" (context) in Arabic views
2. WHEN viewing buttons or links THEN the System SHALL replace "تحميل" (download) with "دخول" (enter) or "عرض" (view)
3. WHEN viewing the navigation THEN the System SHALL update menu items to use context terminology
4. WHEN viewing page titles THEN the System SHALL use "السياقات" (contexts) instead of "الاختصارات" (shortcuts)
5. WHERE English interface is used THEN the System SHALL display "Context" instead of "Shortcut"

### Requirement 6

**User Story:** As a developer, I want to maintain backend naming conventions, so that database migrations and refactoring are minimized.

#### Acceptance Criteria

1. WHEN accessing database tables THEN the System SHALL continue using "shortcuts" table name
2. WHEN using models THEN the System SHALL keep the Shortcut model class name
3. WHEN using foreign keys THEN the System SHALL maintain "shortcut_id" column names
4. WHEN writing controller logic THEN the System SHALL keep ShortcutController and related class names
5. WHEN updating views only THEN the System SHALL not require database migrations for terminology changes

### Requirement 7

**User Story:** As a user, I want to see context metadata (icon, color, description), so that I can quickly identify topics.

#### Acceptance Criteria

1. WHEN viewing a context list THEN the System SHALL display icon and color for each context
2. WHEN viewing a context page THEN the System SHALL prominently show the context icon and color
3. WHEN creating or editing a context THEN the System SHALL provide icon and color selection options
4. WHEN displaying context cards THEN the System SHALL apply the selected color as a visual identifier
5. WHEN a context has no custom icon THEN the System SHALL display a default icon
