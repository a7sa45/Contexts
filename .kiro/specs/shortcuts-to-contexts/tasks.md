# Implementation Plan

- [x] 1. Update database schema




- [ ] 1.1 Create migration to make URL field nullable in shortcuts table
  - Modify shortcuts table to allow null values for url column
  - This allows contexts to exist without download links


  - _Requirements: 1.1, 6.1, 6.3_

- [ ] 1.2 Create migration to add shortcut_id to tweets table
  - Add foreign key column shortcut_id to tweets table


  - Set as nullable temporarily for existing data
  - Add foreign key constraint with cascade delete
  - _Requirements: 4.1, 4.4, 6.1, 6.3_

- [ ] 1.3 Run migrations and verify schema changes
  - Execute migrations in development environment
  - Verify shortcuts.url is nullable
  - Verify tweets.shortcut_id exists with proper constraints
  - _Requirements: 6.1, 6.3_

- [x] 2. Update models and relationships


- [x] 2.1 Update Shortcut model


  - Make 'url' nullable in fillable array
  - Add tweets() relationship method (hasMany)
  - Keep model class name as "Shortcut"
  - _Requirements: 1.2, 2.1, 6.2_

- [x] 2.2 Update Tweet model


  - Add 'shortcut_id' to fillable array
  - Add shortcut() relationship method (belongsTo)
  - Keep model class name as "Tweet"
  - _Requirements: 4.1, 6.2_

- [ ]* 2.3 Write property test for context creation
  - **Property 1: Context creation stores all required fields**
  - **Validates: Requirements 1.2**

- [ ]* 2.4 Write property test for cascade delete
  - **Property 7: Context deletion cascades to tweets**
  - **Validates: Requirements 4.4**

- [x] 3. Update ShortcutController


- [x] 3.1 Remove URL validation from store() method


  - Remove 'url' from validation rules array
  - Remove 'url' from create data array
  - _Requirements: 1.1, 1.5_

- [x] 3.2 Remove URL validation from update() method


  - Remove 'url' from validation rules array
  - Remove 'url' from update data array
  - _Requirements: 1.1_

- [x] 3.3 Update show() method to load tweets


  - Eager load tweets relationship with orderBy created_at desc
  - Pass tweets to view
  - _Requirements: 2.1, 2.3, 2.5_

- [ ]* 3.4 Write property test for validation rejection
  - **Property 2: Empty context fields are rejected**
  - **Validates: Requirements 1.5**

- [ ]* 3.5 Write property test for tweet display
  - **Property 4: Context page displays all associated tweets**
  - **Validates: Requirements 2.1, 2.3, 2.5**

- [x] 4. Update TweetController


- [x] 4.1 Add shortcut_id validation to store() method


  - Add 'shortcut_id' to validation rules with 'required' and 'exists:shortcuts,id'
  - Add 'shortcut_id' to create data array
  - Add Arabic error message for missing context
  - _Requirements: 4.1, 4.2_

- [x] 4.2 Update index() method to support context filtering


  - Add optional shortcut_id query parameter
  - Filter tweets by shortcut_id when provided
  - _Requirements: 4.5_

- [x] 4.3 Update show() method to load shortcut relationship


  - Eager load shortcut (context) for display
  - _Requirements: 4.3_

- [ ]* 4.4 Write property test for tweet validation
  - **Property 5: Tweet creation requires context**
  - **Validates: Requirements 4.1, 4.2**

- [ ]* 4.5 Write property test for comment linking
  - **Property 8: External comments link to correct context**
  - **Validates: Requirements 3.2**

- [x] 5. Update shortcut views - remove URL field


- [x] 5.1 Update shortcuts/create.blade.php


  - Remove URL input field from form
  - Update page title to use "سياق" instead of "اختصار"
  - Update submit button text to "إنشاء سياق"
  - _Requirements: 1.1, 5.1, 5.4_

- [x] 5.2 Update shortcuts/edit.blade.php


  - Remove URL input field from form
  - Update page title to use "سياق" instead of "اختصار"
  - Update submit button text to "تحديث السياق"
  - _Requirements: 1.1, 5.1, 5.4_

- [x] 6. Update shortcut views - terminology changes


- [x] 6.1 Update shortcuts/index.blade.php


  - Replace all "اختصار" with "سياق"
  - Replace "الاختصارات" with "السياقات"
  - Update page title and meta description
  - Update empty state message to "لا توجد سياقات"
  - Update add button text to "اضافة سياق"
  - _Requirements: 5.1, 5.4_

- [ ]* 6.2 Write property test for Arabic terminology
  - **Property 3: Arabic terminology consistency**
  - **Validates: Requirements 1.3, 5.1, 5.4**

- [x] 7. Redesign shortcuts/show.blade.php


- [x] 7.1 Remove download button section


  - Remove the button with "تحميل" text and download functionality
  - Remove onclick event that navigates to URL
  - _Requirements: 5.2_

- [x] 7.2 Add tweets listing section


  - Add heading "التغريدات في هذا السياق"
  - Loop through $shortcut->tweets
  - Display each tweet with user info, content, timestamp
  - Show empty state "لا توجد تغريدات في هذا السياق بعد" when no tweets
  - Order tweets by created_at descending
  - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

- [x] 7.3 Update external comments section heading


  - Change heading to "التعليقات على السياق" to distinguish from tweet comments
  - Keep existing comment display and form functionality
  - _Requirements: 3.1, 3.3, 3.5_

- [x] 7.4 Update page terminology


  - Replace "اختصار" with "سياق" in all text
  - Update share messages to reference "سياق"
  - _Requirements: 5.1_

- [ ]* 7.5 Write property test for download button removal
  - **Property 10: Download button is removed**
  - **Validates: Requirements 5.2**

- [x] 8. Update tweet views


- [x] 8.1 Add context selection to tweets/create.blade.php


  - Add dropdown/select field for shortcut_id
  - Load all shortcuts (contexts) for selection
  - Display context icon and color in dropdown options
  - Make field required with Arabic label "السياق"
  - Add validation error display
  - _Requirements: 4.1, 4.2_

- [x] 8.2 Update tweets/index.blade.php to show context


  - Add context badge to each tweet card
  - Display context icon and color
  - Add link to context page
  - _Requirements: 4.3, 7.1_

- [x] 8.3 Update tweets/show.blade.php to show context


  - Add context badge at top of tweet
  - Display context icon, color, and title
  - Add link to context page
  - _Requirements: 4.3, 7.1_

- [ ]* 8.4 Write property test for tweet rendering
  - **Property 6: Tweet displays context information**
  - **Validates: Requirements 4.3**

- [ ]* 8.5 Write property test for visual identifiers
  - **Property 11: Context visual identifiers are displayed**
  - **Validates: Requirements 7.1, 7.4**

- [x] 9. Update navigation and layout


- [x] 9.1 Update navigation menu in layouts/app.blade.php


  - Replace "الاختصارات" with "السياقات" in menu items
  - Update route labels
  - _Requirements: 5.3_

- [x] 9.2 Update home page references


  - Update any references to shortcuts on home page
  - Use "سياق" terminology
  - _Requirements: 5.1_

- [x] 10. Update language files


- [x] 10.1 Update Arabic language file (resources/lang/ar.json)


  - Add translations for new context terminology
  - Add error messages for tweet validation
  - Update existing shortcut translations to context
  - _Requirements: 5.1, 5.4_


- [x] 10.2 Update English language file if exists

  - Replace "Shortcut" with "Context"
  - Update related terminology
  - _Requirements: 5.5_

- [x] 11. Handle existing data migration


- [x] 11.1 Create data migration script for existing tweets


  - Identify tweets without shortcut_id
  - Either assign to default context or delete orphaned tweets
  - Make shortcut_id non-nullable after data cleanup
  - _Requirements: 4.1_

- [x] 11.2 Update existing shortcuts to have null URLs


  - Set url to null for shortcuts that will become contexts
  - Or keep existing URLs if they should remain
  - _Requirements: 1.1_

- [x] 12. Update comment ownership display


- [x] 12.1 Verify comment edit/delete authorization


  - Ensure edit/delete options only show for comment owners
  - Test with different user accounts
  - _Requirements: 3.4_

- [ ]* 12.2 Write property test for comment ownership
  - **Property 9: Comment ownership controls visibility**
  - **Validates: Requirements 3.4**

- [x] 13. Checkpoint - Ensure all tests pass



  - Ensure all tests pass, ask the user if questions arise.

- [x] 14. Manual testing and verification


- [x] 14.1 Test context creation flow

  - Create new context without URL
  - Verify it saves correctly
  - Verify terminology is correct in Arabic

- [x] 14.2 Test tweet creation with context

  - Create tweet and select context
  - Verify validation requires context
  - Verify tweet appears on context page

- [x] 14.3 Test context page display

  - View context with tweets
  - Verify tweets display in correct order
  - Verify external comments section is separate
  - Verify no download button exists

- [x] 14.4 Test cascade delete

  - Create context with tweets
  - Delete context
  - Verify tweets are also deleted

- [x] 14.5 Test visual elements

  - Verify icons and colors display correctly
  - Test responsive design
  - Verify RTL layout for Arabic

- [x] 15. Final checkpoint - Ensure all tests pass


  - Ensure all tests pass, ask the user if questions arise.
