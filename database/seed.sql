USE pokejornada;

INSERT INTO users (name, email, password, starter) VALUES
('Treinador Demo', 'demo@pokejornada.com', '$2y$12$8vZrc6SR4vvGU6qZ8hbnTezhJT.fUMY.IudeON02BLMx7kkw3I.o2', 'pikachu');

SET @demo = LAST_INSERT_ID();

INSERT INTO tasks (user_id, title, description, category, priority, due_date, done) VALUES
(@demo, 'Capturar um Eevee na Rota 4', 'Levar Ultra Balls e Pikachu pra enfraquecer sem derrotar.', 'captura', 'alta', CURDATE() + INTERVAL 3 DAY, 0),
(@demo, 'Vencer o ginásio de Pewter', 'Brock usa tipo pedra, treinar o Bulbasaur antes.', 'ginasio', 'alta', CURDATE() + INTERVAL 7 DAY, 0),
(@demo, 'Treinar Charmander até o nível 16', NULL, 'treino', 'media', CURDATE() + INTERVAL 10 DAY, 0),
(@demo, 'Explorar a Caverna da Lua', 'Procurar fósseis e pedras evolutivas.', 'exploracao', 'baixa', NULL, 0),
(@demo, 'Revanche contra o rival', 'Ele tem um Pidgeotto, levar Pikachu.', 'batalha', 'media', CURDATE() - INTERVAL 1 DAY, 0),
(@demo, 'Comprar 10 Poké Balls no PokéMart', NULL, 'exploracao', 'baixa', NULL, 1),
(@demo, 'Capturar um Pidgey', 'Primeira captura na Rota 1.', 'captura', 'media', NULL, 1);

INSERT INTO pokemons (user_id, pokedex_number, species, nickname, type, level, in_team, captured_at) VALUES
(@demo, 25, 'Pikachu', 'Faísca', 'eletrico', 18, 1, CURDATE() - INTERVAL 30 DAY),
(@demo, 1, 'Bulbasaur', NULL, 'planta', 14, 1, CURDATE() - INTERVAL 21 DAY),
(@demo, 4, 'Charmander', 'Brasa', 'fogo', 13, 1, CURDATE() - INTERVAL 18 DAY),
(@demo, 7, 'Squirtle', NULL, 'agua', 11, 0, CURDATE() - INTERVAL 12 DAY),
(@demo, 133, 'Eevee', NULL, 'normal', 9, 0, CURDATE() - INTERVAL 5 DAY);