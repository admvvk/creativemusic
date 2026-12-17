SET NAMES utf8mb4;

INSERT INTO creators (id, name, slug) VALUES
    (1, 'Мой Креатор', 'moy-kreator'),
    (2, 'Test Creator', 'test-creator');

INSERT INTO projects (id, creator_id, name, slug) VALUES
    (1, 1, 'Żółty Projekt', 'zolty-projekt'),
    (2, 1, 'Второй Проект', 'vtoroy-proekt'),
    (3, 2, 'Test Project', 'test-project');

INSERT INTO albums (id, project_id, name, slug) VALUES
    (1, 1, 'Альбом 1', 'albom-1'),
    (2, 1, 'Drugi Album', 'drugi-album'),
    (3, 2, 'Пустой Альбом', 'pustoy-albom'),
    (4, 3, 'Test Album', 'test-album');

INSERT INTO tracks (id, album_id, title, slug, position) VALUES
    (1, 1, 'Песня 1', 'pesnya-1', 1),
    (2, 1, 'Piosenka Żółta', 'piosenka-zolta', 2),
    (3, 1, 'Piosenka Bez Pliku', 'piosenka-bez-pliku', 3),
    (4, 2, 'Track One', 'track-one', 1),
    (5, 4, 'Test Track', 'test-track', 1);
