-- ============================================================
-- Update all course prices to €40/month
-- Family discount: €35/child when two children enroll
-- Run this in phpMyAdmin → Import (or paste into the SQL tab).
-- ============================================================

USE shkolla_digjitale_gjilan;

UPDATE courses SET price = '€40/muaj';

-- Store the family-discount info in site_settings so it's editable later
INSERT INTO site_settings (setting_key, setting_value) VALUES
  ('price_default',           '€40/muaj'),
  ('price_family_discount',   '€35/fëmijë'),
  ('price_discount_note',     'Nëse regjistrohen dy fëmijë, çmimi është €35/muaj për secilin fëmijë.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
