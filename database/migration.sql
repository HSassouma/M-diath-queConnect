
ALTER TABLE ouvrage
ADD COLUMN type_ouvrage ENUM('livre', 'dvd')
NOT NULL DEFAULT 'livre';

-- 2. Rendre ISBN facultatif pour permettre les DVD

ALTER TABLE ouvrage
MODIFY COLUMN isbn VARCHAR(15) NULL;

-- 3. Ajouter la durée du DVD en minutes

ALTER TABLE ouvrage
ADD COLUMN duree_minutes INT NULL;

-- 4. Vérifier la cohérence des données selon le type

ALTER TABLE ouvrage
ADD CONSTRAINT chk_ouvrage_type
CHECK (
    (type_ouvrage = 'livre'
        AND isbn IS NOT NULL
        AND duree_minutes IS NULL)
    OR
    (type_ouvrage = 'dvd'
        AND isbn IS NULL
        AND duree_minutes IS NOT NULL
        AND duree_minutes > 0)
);
