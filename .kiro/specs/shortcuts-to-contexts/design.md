# Design Document

## Overview

This design transforms the existing Shortcuts system into a Contexts/Topics system while maintaining backend compatibility. The transformation is primarily a presentation-layer change that recontextualizes shortcuts as topic containers for tweets. The key architectural decision is to keep all database tables, models, and controller names unchanged (using "shortcut" terminology) while updating all user-facing views to display "سياق" (context) terminology in Arabic and "Context" in English.

The system will add a foreign key relationship between tweets and shortcuts (contexts), making every tweet belong to a specific context. The shortcut detail page will be redesigned to show tweets within that context instead of providing a download link.

## Architecture

### Layer Structure

1. **Data Layer** (No changes)
   - Database tables: `shortcuts`, `tweets`, `comments`, `tweet_comments`
   - Models: `Shortcut`, `Tweet`, `Comment`, `TweetComment`
   - Relationships remain intact

2. **Business Logic Layer** (Minimal changes)
   - Controllers: `ShortcutController`, `TweetController`, `CommentController`
   - Remove URL validation from shortcut creation
   - Add context selection to tweet creation
   - Update shortcut show page logic to load related tweets

3. **Presentation Layer** (Major changes)
   - All views: Replace "اختصار" with "سياق" in Arabic
   - Replace "Shortcut" with "Context" in English
   - Remove download button, add "enter context" button
   - Redesign shortcut show page to display tweets
   - Update forms to remove URL field

### Key Architectural Decisions

1. **Backend Naming Preservation**: Keep all database and code naming as "shortcut" to avoid extensive refactoring and migration risks
2. **Presentation Layer Abstraction**: Use view-level terminology changes to rebrand without touching core logic
3. **Relationship Addition**: Add `shortcut_id` foreign key to tweets table to establish context ownership
4. **Page Repurposing**: Transform shortcut show page from download page to tweet listing page

## Components and Interfaces

### Modified Components

#### 1. ShortcutController
**Changes:**
- Remove `url` from validation rules in `store()` and `update()` methods
- Make `url` field nullable or remove it from fillable array
- Update `show()` method to eager load tweets: `$shortcut->load('tweets')`
- Keep all other methods unchanged

**Interface:**
```php
class ShortcutController extends Controller
{
    public function show(Shortcut $shortcut)
    {
        $shortcut->load(['tweets' => function($query) {
            $query->orderBy('created_at', 'desc');
        }]);
        return view('shortcuts.show', compact('shortcut'));
    }
    
    public function store(Request $request)
    {
        $data = request()->validate([
            'title'  => ['required', 'string'],
            'body'   => ['required', 'string'],
            // 'url' removed
            'icon'   => ['required', 'string'],
            'color'  => ['required', 'string'],    
        ]);
        // ... rest of method
    }
}
```

#### 2. TweetController
**Changes:**
- Add `shortcut_id` to validation and fillable fields
- Add context selection dropdown to create form
- Display context badge on tweet cards

**Interface:**
```php
class TweetController extends Controller
{
    public function store(Request $request)
    {
        $data = request()->validate([
            'content' => ['required', 'string', 'max:280'],
            'shortcut_id' => ['required', 'exists:shortcuts,id'],
        ]);
        
        auth()->user()->tweets()->create($data);
        return redirect()->back();
    }
}
```

#### 3. Shortcut Model
**Changes:**
- Add relationship to tweets
- Make `url` field nullable in fillable array

**Interface:**
```php
class Shortcut extends Model
{
    protected $fillable = [
        'title',
        'url', // nullable
        'body',
        'icon',
        'color',
        'user_id',
    ];
    
    public function tweets()
    {
        return $this->hasMany(Tweet::class);
    }
}
```

#### 4. Tweet Model
**Changes:**
- Add `shortcut_id` to fillable array
- Add relationship to shortcut (context)

**Interface:**
```php
class Tweet extends Model
{
    protected $fillable = [
        'content',
        'user_id',
        'shortcut_id', // new
    ];
    
    public function shortcut()
    {
        return $this->belongsTo(Shortcut::class);
    }
}
```

### View Components

#### 1. shortcuts/index.blade.php
**Changes:**
- Replace all instances of "اختصار" with "سياق"
- Replace "الاختصارات" with "السياقات"
- Update empty state message
- Update "اضافة اختصار" to "اضافة سياق"

#### 2. shortcuts/show.blade.php
**Changes:**
- Remove download button section
- Add tweets listing section below context card
- Display tweets in reverse chronological order
- Keep external comments section (existing comments on shortcut)
- Add visual separator between external comments and tweets
- Add "دخول" or "عرض التغريدات" button instead of "تحميل"

**Layout Structure:**
```
[Context Header Card]
  - Icon, Color, Title
  - Description
  - Like/Share buttons
  
[Tweets Section]
  - "التغريدات في هذا السياق" heading
  - Tweet cards (with user, content, timestamp)
  - Each tweet links to tweet detail page
  
[External Comments Section]
  - "التعليقات على السياق" heading
  - Comment cards
  - Add comment form
```

#### 3. shortcuts/create.blade.php & edit.blade.php
**Changes:**
- Remove URL input field
- Update labels: "اختصار" → "سياق"
- Update submit button text
- Update page title

#### 4. tweets/create.blade.php
**Changes:**
- Add context selection dropdown
- Load all contexts for selection
- Make context selection required
- Display context icon and color in dropdown

#### 5. tweets/index.blade.php & show.blade.php
**Changes:**
- Display context badge on each tweet
- Add link to context page
- Show context icon and color

## Data Models

### Database Schema Changes

#### Migration: Add shortcut_id to tweets table
```php
Schema::table('tweets', function (Blueprint $table) {
    $table->foreignId('shortcut_id')
          ->nullable() // temporarily nullable for existing data
          ->constrained('shortcuts')
          ->onDelete('cascade');
});
```

#### Migration: Make url nullable in shortcuts table
```php
Schema::table('shortcuts', function (Blueprint $table) {
    $table->string('url')->nullable()->change();
});
```

### Relationships

```
User (1) ──── (N) Shortcuts (Contexts)
User (1) ──── (N) Tweets
User (1) ──── (N) Comments (External comments on contexts)
User (1) ──── (N) TweetComments

Shortcut (1) ──── (N) Comments (External comments)
Shortcut (1) ──── (N) Tweets (NEW RELATIONSHIP)

Tweet (1) ──── (N) TweetComments
Tweet (1) ──── (N) Retweets
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Acceptance Criteria Testing Prework

1.1 WHEN a user accesses the creation form THEN the System SHALL display fields for context title, description, icon, and color (removing the URL field)
Thoughts: This is about what UI elements should be present on a specific page. We can test this by loading the create form and checking that the URL field is not present and other fields are present.
Testable: yes - example

1.2 WHEN a user submits a new context THEN the System SHALL store it in the shortcuts table with user_id
Thoughts: This is about the behavior across all valid context submissions. We can generate random context data and verify it gets stored correctly with the user_id.
Testable: yes - property

1.3 WHEN displaying contexts THEN the System SHALL show "سياق" (context) instead of "اختصار" (shortcut) in all Arabic views
Thoughts: This is about rendering behavior across all contexts. We can generate random contexts and verify the rendered HTML contains "سياق" and not "اختصار".
Testable: yes - property

1.4 WHERE the interface language is Arabic THEN the System SHALL use "سياق" terminology consistently
Thoughts: This is about consistent terminology across the entire Arabic interface. This is more of a manual review requirement than an automated test.
Testable: no

1.5 WHEN a context is created THEN the System SHALL validate that title and body fields are not empty
Thoughts: This is about input validation behavior. We can test with empty strings and whitespace-only strings to ensure they're rejected.
Testable: yes - property

2.1 WHEN a user clicks on a context THEN the System SHALL navigate to the context page showing all tweets belonging to that context
Thoughts: This is about navigation and data loading. We can create a context with random tweets and verify the page loads with those tweets.
Testable: yes - property

2.2 WHEN displaying the context page THEN the System SHALL show the context title, description, icon, and color at the top
Thoughts: This is about what elements should be present on a specific page. We can test by loading a context page and verifying these elements exist.
Testable: yes - example

2.3 WHEN displaying the context page THEN the System SHALL list all tweets that belong to this context
Thoughts: This is about data completeness. For any context with tweets, all those tweets should appear on the page.
Testable: yes - property

2.4 WHEN no tweets exist in a context THEN the System SHALL display an appropriate empty state message
Thoughts: This is testing a specific edge case - empty context.
Testable: yes - edge case

2.5 WHEN displaying tweets in a context THEN the System SHALL show them in reverse chronological order
Thoughts: This is about ordering behavior. We can create tweets with different timestamps and verify they appear in the correct order.
Testable: yes - property

3.1 WHEN viewing a context page THEN the System SHALL display existing external comments on that context
Thoughts: This is about data display. For any context with comments, those comments should appear.
Testable: yes - property

3.2 WHEN a user submits a comment on a context THEN the System SHALL store it linked to the context (shortcut_id)
Thoughts: This is about data persistence across all valid comments. We can generate random comments and verify they're stored with the correct shortcut_id.
Testable: yes - property

3.3 WHEN displaying external comments THEN the System SHALL show commenter name, comment text, and timestamp
Thoughts: This is about what information should be present in rendered comments. We can verify the rendered output contains these fields.
Testable: yes - property

3.4 WHEN a user owns a comment THEN the System SHALL provide edit and delete options
Thoughts: This is about authorization and UI elements. We can test by creating comments with different owners and verifying edit/delete buttons appear only for owners.
Testable: yes - property

3.5 WHEN external comments are displayed THEN the System SHALL separate them visually from tweet discussions
Thoughts: This is about visual design, which isn't easily testable programmatically.
Testable: no

4.1 WHEN creating a tweet THEN the System SHALL require selection of a context (shortcut_id as foreign key)
Thoughts: This is about validation behavior. We can attempt to create tweets without a shortcut_id and verify they're rejected.
Testable: yes - property

4.2 WHEN a user attempts to create a tweet without a context THEN the System SHALL prevent submission and display an error message
Thoughts: This is the same as 4.1, testing validation error handling.
Testable: yes - property (can be combined with 4.1)

4.3 WHEN displaying a tweet THEN the System SHALL show which context it belongs to
Thoughts: This is about rendering behavior. For any tweet, the rendered output should include its context information.
Testable: yes - property

4.4 WHEN a context is deleted THEN the System SHALL handle associated tweets according to cascade rules
Thoughts: This is about referential integrity. We can create a context with tweets, delete the context, and verify tweets are also deleted (cascade).
Testable: yes - property

4.5 WHEN listing tweets THEN the System SHALL allow filtering by context
Thoughts: This is about filtering functionality. We can create tweets in different contexts and verify filtering works correctly.
Testable: yes - property

5.1 WHEN viewing any page with shortcuts THEN the System SHALL display "سياق" (context) in Arabic views
Thoughts: This is similar to 1.3, about consistent terminology across pages.
Testable: yes - property (can be combined with 1.3)

5.2 WHEN viewing buttons or links THEN the System SHALL replace "تحميل" (download) with "دخول" (enter) or "عرض" (view)
Thoughts: This is about button text across the interface. We can verify buttons don't contain "تحميل".
Testable: yes - property

5.3 WHEN viewing the navigation THEN the System SHALL update menu items to use context terminology
Thoughts: This is about navigation menu content, which is a specific UI element.
Testable: yes - example

5.4 WHEN viewing page titles THEN the System SHALL use "السياقات" (contexts) instead of "الاختصارات" (shortcuts)
Thoughts: This is about page title content across different pages.
Testable: yes - property

5.5 WHERE English interface is used THEN the System SHALL display "Context" instead of "Shortcut"
Thoughts: This is about English terminology, similar to Arabic terminology requirements.
Testable: yes - property

6.1 WHEN accessing database tables THEN the System SHALL continue using "shortcuts" table name
Thoughts: This is about database schema, which is verified by migrations and schema inspection.
Testable: yes - example

6.2 WHEN using models THEN the System SHALL keep the Shortcut model class name
Thoughts: This is about code structure, verified by checking class names exist.
Testable: yes - example

6.3 WHEN using foreign keys THEN the System SHALL maintain "shortcut_id" column names
Thoughts: This is about database schema naming conventions.
Testable: yes - example

6.4 WHEN writing controller logic THEN the System SHALL keep ShortcutController and related class names
Thoughts: This is about code structure and naming.
Testable: yes - example

6.5 WHEN updating views only THEN the System SHALL not require database migrations for terminology changes
Thoughts: This is about the scope of changes, more of a development constraint than a testable property.
Testable: no

7.1 WHEN viewing a context list THEN the System SHALL display icon and color for each context
Thoughts: This is about rendering behavior. For any context, the rendered list should include icon and color.
Testable: yes - property

7.2 WHEN viewing a context page THEN the System SHALL prominently show the context icon and color
Thoughts: This is about specific page layout, similar to 7.1.
Testable: yes - example

7.3 WHEN creating or editing a context THEN the System SHALL provide icon and color selection options
Thoughts: This is about form elements being present.
Testable: yes - example

7.4 WHEN displaying context cards THEN the System SHALL apply the selected color as a visual identifier
Thoughts: This is about CSS styling being applied correctly. For any context with a color, that color should appear in the rendered HTML.
Testable: yes - property

7.5 WHEN a context has no custom icon THEN the System SHALL display a default icon
Thoughts: This is an edge case for missing icon data.
Testable: yes - edge case

### Property Reflection

After reviewing all testable properties, the following consolidations can be made:

- Properties 1.3 and 5.1 are redundant (both test Arabic terminology display) → Combine into one
- Properties 4.1 and 4.2 are redundant (both test context requirement validation) → Combine into one
- Properties 7.1 and 7.4 overlap significantly (both test color display) → Combine into one comprehensive property

### Correctness Properties

Property 1: Context creation stores all required fields
*For any* valid context data (title, body, icon, color), when a user creates a context, the system should store it in the shortcuts table with the user_id and all provided fields
**Validates: Requirements 1.2**

Property 2: Empty context fields are rejected
*For any* context submission where title or body is empty or whitespace-only, the system should reject the submission and return a validation error
**Validates: Requirements 1.5**

Property 3: Arabic terminology consistency
*For any* page displaying contexts in Arabic, the rendered HTML should contain "سياق" or "السياقات" and should not contain "اختصار" or "الاختصارات"
**Validates: Requirements 1.3, 5.1, 5.4**

Property 4: Context page displays all associated tweets
*For any* context with tweets, when loading the context page, all tweets belonging to that context should be displayed in reverse chronological order
**Validates: Requirements 2.1, 2.3, 2.5**

Property 5: Tweet creation requires context
*For any* tweet submission without a valid shortcut_id, the system should reject the submission and return a validation error
**Validates: Requirements 4.1, 4.2**

Property 6: Tweet displays context information
*For any* tweet, when rendered, the output should include the context (shortcut) title and visual identifier (icon/color)
**Validates: Requirements 4.3**

Property 7: Context deletion cascades to tweets
*For any* context with associated tweets, when the context is deleted, all associated tweets should also be deleted from the database
**Validates: Requirements 4.4**

Property 8: External comments link to correct context
*For any* comment submitted on a context page, the stored comment should have a shortcut_id matching the context being viewed
**Validates: Requirements 3.2**

Property 9: Comment ownership controls visibility
*For any* comment, edit and delete options should be visible only when the authenticated user's ID matches the comment's user_id
**Validates: Requirements 3.4**

Property 10: Download button is removed
*For any* context page in the updated system, the rendered HTML should not contain "تحميل" (download) button text
**Validates: Requirements 5.2**

Property 11: Context visual identifiers are displayed
*For any* context with icon and color values, when rendered in a list or detail view, the HTML should include the icon class and color gradient styling
**Validates: Requirements 7.1, 7.4**

## Error Handling

### Validation Errors

1. **Context Creation**
   - Empty title or body: Return validation error with Arabic message
   - Invalid icon or color format: Return validation error
   - Unauthenticated user: Redirect to login

2. **Tweet Creation**
   - Missing shortcut_id: Return validation error "يجب اختيار سياق للتغريدة"
   - Invalid shortcut_id: Return validation error "السياق المحدد غير موجود"
   - Empty content: Return validation error

3. **Comment Creation**
   - Empty comment text: Return validation error
   - Invalid shortcut_id: Return 404 error

### Database Errors

1. **Foreign Key Violations**
   - Attempting to create tweet with non-existent shortcut_id: Catch and return user-friendly error
   - Cascade delete failures: Log error and show generic error message

2. **Migration Errors**
   - Existing tweets without shortcut_id: Make field temporarily nullable, then update existing records or delete orphaned tweets

### UI Error States

1. **Empty States**
   - No contexts exist: Show "لا توجد سياقات" with create button
   - No tweets in context: Show "لا توجد تغريدات في هذا السياق بعد"
   - No comments: Show "كن أول من يعلق"

2. **404 Errors**
   - Context not found: Show custom 404 page with Arabic message
   - Tweet not found: Show custom 404 page

## Testing Strategy

### Unit Testing

Unit tests will cover specific examples and edge cases:

1. **Controller Tests**
   - Test shortcut creation without URL field
   - Test shortcut show page loads tweets
   - Test tweet creation requires shortcut_id
   - Test validation errors return correct messages

2. **Model Tests**
   - Test Shortcut-Tweet relationship
   - Test cascade delete behavior
   - Test model fillable fields

3. **View Tests**
   - Test create form doesn't include URL field (Example test for 1.1)
   - Test context page displays required elements (Example test for 2.2)
   - Test navigation menu uses context terminology (Example test for 5.3)
   - Test database table names remain unchanged (Example test for 6.1)
   - Test model class names remain unchanged (Example test for 6.2)
   - Test foreign key column names (Example test for 6.3)
   - Test controller class names (Example test for 6.4)
   - Test form includes icon and color fields (Example test for 7.3)
   - Test context page shows icon and color (Example test for 7.2)

4. **Edge Case Tests**
   - Test empty context displays message (Edge case for 2.4)
   - Test context with no icon shows default (Edge case for 7.5)

### Property-Based Testing

Property-based tests will verify universal properties across all inputs using **PHPUnit with Eris** (a property-based testing library for PHP).

Each property-based test will:
- Run a minimum of 100 iterations
- Generate random valid inputs
- Verify the property holds for all generated inputs
- Be tagged with the corresponding correctness property from this design document

**Testing Framework**: PHPUnit with Eris library
**Installation**: `composer require --dev giorgiosironi/eris`

Property-based tests will cover:
- Property 1: Context creation (Requirements 1.2)
- Property 2: Validation rejection (Requirements 1.5)
- Property 3: Terminology consistency (Requirements 1.3, 5.1, 5.4)
- Property 4: Tweet display (Requirements 2.1, 2.3, 2.5)
- Property 5: Tweet validation (Requirements 4.1, 4.2)
- Property 6: Tweet rendering (Requirements 4.3)
- Property 7: Cascade delete (Requirements 4.4)
- Property 8: Comment linking (Requirements 3.2)
- Property 9: Comment ownership (Requirements 3.4)
- Property 10: Button text (Requirements 5.2)
- Property 11: Visual identifiers (Requirements 7.1, 7.4)

### Integration Testing

1. **Full Flow Tests**
   - Create context → Create tweet in context → View context page with tweet
   - Create context → Add external comment → Verify comment appears
   - Delete context → Verify tweets are deleted

2. **UI Flow Tests**
   - Navigate through Arabic interface and verify terminology
   - Test like/share functionality on context pages
   - Test comment edit/delete for owners

### Manual Testing Checklist

1. Visual design verification (spacing, colors, layout)
2. Arabic text rendering and RTL layout
3. Responsive design on mobile devices
4. Browser compatibility (Chrome, Firefox, Safari)
5. Accessibility (screen readers, keyboard navigation)
