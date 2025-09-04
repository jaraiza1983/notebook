-- Migration script to add user tracking fields to content_blocks table
-- Run this script to update existing content_blocks table

USE notebook_app;

-- Add new columns to content_blocks table
ALTER TABLE content_blocks 
ADD COLUMN created_by INT NOT NULL DEFAULT 1 AFTER position,
ADD COLUMN updated_by INT NOT NULL DEFAULT 1 AFTER created_by;

-- Add foreign key constraints
ALTER TABLE content_blocks 
ADD CONSTRAINT fk_content_blocks_created_by 
FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE;

ALTER TABLE content_blocks 
ADD CONSTRAINT fk_content_blocks_updated_by 
FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE CASCADE;

-- Add indexes for better performance
ALTER TABLE content_blocks 
ADD INDEX idx_created_by (created_by),
ADD INDEX idx_updated_by (updated_by);

-- Update existing content blocks to set created_by and updated_by based on page ownership
UPDATE content_blocks cb 
INNER JOIN pages p ON cb.page_id = p.id 
SET cb.created_by = p.user_id, cb.updated_by = p.user_id 
WHERE cb.created_by = 1 OR cb.updated_by = 1;

-- Remove default values after migration
ALTER TABLE content_blocks 
MODIFY COLUMN created_by INT NOT NULL,
MODIFY COLUMN updated_by INT NOT NULL;
