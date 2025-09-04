# Content Blocks User Tracking Update

This update adds user tracking to content blocks, allowing the system to track which user created each content block and which user last updated it.

## Changes Made

### Database Schema Updates
- Added `created_by` and `updated_by` fields to the `content_blocks` table
- Added foreign key constraints to reference the `users` table
- Added indexes for better performance

### Function Updates
- Updated `createContentBlock()` function to include user tracking
- Updated `updateContentBlock()` function to track who last updated the block
- Enhanced `getContentBlocks()` function to include user information

### API Updates
- Modified `api/content_blocks.php` to pass user_id to content block functions

### Frontend Updates
- Updated `page.php` to display user information for each content block
- Updated JavaScript functions to show user tracking in newly created blocks

## Migration Instructions

### For New Installations
If you're setting up the system for the first time, the updated schema in `database/schema.sql` already includes the new fields.

### For Existing Installations
If you have an existing database with content blocks, run the migration script:

1. **Backup your database first!**
2. Run the migration script:
   ```sql
   source database/migration_content_blocks_user_tracking.sql
   ```

The migration script will:
- Add the new columns with default values
- Add foreign key constraints
- Add performance indexes
- Update existing content blocks to set created_by and updated_by based on page ownership
- Remove default values after migration

## New Features

### User Tracking Display
Each content block now shows:
- Who created the block (with user icon)
- Who last updated the block (if different from creator)

### Enhanced Data Integrity
- Foreign key constraints ensure data consistency
- Indexes improve query performance
- User tracking provides audit trail

## Database Schema

The updated `content_blocks` table now includes:

```sql
CREATE TABLE content_blocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_id INT NOT NULL,
    type ENUM('text', 'image') NOT NULL DEFAULT 'text',
    content LONGTEXT,
    position INT NOT NULL DEFAULT 0,
    created_by INT NOT NULL,
    updated_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_page_id (page_id),
    INDEX idx_position (position),
    INDEX idx_created_by (created_by),
    INDEX idx_updated_by (updated_by)
);
```

## Testing

After applying the migration:
1. Create a new content block and verify it shows "Created by: [Your Username]"
2. Edit an existing content block and verify it shows "Updated by: [Your Username]"
3. Check that existing content blocks display the correct user information
4. Verify that the system works correctly for multiple users
