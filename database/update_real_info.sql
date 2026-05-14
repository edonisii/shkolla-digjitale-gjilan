-- ============================================================
-- Update site_settings with real Shkolla Digjitale Gjilan info
-- Sources: Google Maps + shkolladigjitale.com directory listing
-- Import this in phpMyAdmin → Import, or paste into the SQL tab.
-- ============================================================

USE shkolla_digjitale_gjilan;

UPDATE site_settings SET setting_value = '046 415 300'
  WHERE setting_key = 'phone';

UPDATE site_settings SET setting_value = 'gjilan@shkolladigjitale.com'
  WHERE setting_key = 'email';

UPDATE site_settings SET setting_value = 'Rruga Muharrem Ibrahimi, Dardania 1, Rr. 1, Nr. 1 (pranë Shkollës "Selami Hallaqi"), Gjilan, Kosovë'
  WHERE setting_key = 'address';

UPDATE site_settings SET setting_value = 'https://www.facebook.com/p/Shkolla-Digjitale-Gjilan-61579405277869/'
  WHERE setting_key = 'facebook';

UPDATE site_settings SET setting_value = 'https://www.instagram.com/shkolladigjitale/'
  WHERE setting_key = 'instagram';

UPDATE site_settings SET setting_value = 'https://si.linkedin.com/company/shkolladigjitale'
  WHERE setting_key = 'linkedin';

-- Optional: store geo coordinates so the contact page can render the map
INSERT INTO site_settings (setting_key, setting_value) VALUES
  ('map_lat',  '42.4676953'),
  ('map_lng',  '21.4592802'),
  ('map_zoom', '17')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
