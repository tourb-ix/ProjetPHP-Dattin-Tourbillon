-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 22 nov. 2026 à 20:05
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.3.36
DROP database IF EXISTS imdbco;
CREATE database imdbco;
USE imdbco;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `imdbco`
--

-- --------------------------------------------------------

--
-- Structure de la table `actor`
--

CREATE TABLE `actor` (
  `id_actor` int(10) UNSIGNED NOT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `birth_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `actor`
--

INSERT INTO `actor` (`id_actor`, `firstname`, `lastname`, `birth_date`) VALUES
(1, 'Tim', 'Robbins', '1958-10-16'),
(2, 'Morgan', 'Freeman', '1937-06-01'),
(3, 'Tom', 'Hanks', '1956-07-09'),
(4, 'Robin', 'Wright', '1966-04-08'),
(5, 'Gary', 'Sinise', '1955-03-17'),
(6, 'Michael', 'Clarke Duncan', '1957-12-10'),
(7, 'Leonardo', 'DiCaprio', '1974-11-11'),
(8, 'Kate', 'Winslet', '1975-10-05'),
(9, 'Brad', 'Pitt', '1963-12-18'),
(10, 'Edward', 'Norton', '1969-08-18'),
(11, 'Russel', 'Crowe', '1964-04-07'),
(12, 'Jennifer', 'Connelly', '1970-12-12'),
(13, 'Will', 'Smith', '1968-09-25'),
(14, 'Jadden', 'Smith', '1998-07-08'),
(15, 'Robin', 'Williams', '1951-07-21'),
(16, 'Ben', 'Affleck', '1972-08-15'),
(17, 'Matt', 'Damon', '1970-10-08'),
(18, 'Adrien', 'Brody', '1973-04-14'),
(19, 'Thomas', 'Kretschmann', '1962-09-08'),
(20, 'Christian', 'Bale', '1974-01-30'),
(21, 'Keanu', 'Reeves', '1964-09-02'),
(24, 'Tom', 'Hardy', '1977-09-15'),
(25, 'Charlize', 'Theron', '1975-08-07'),
(26, 'Laurence', 'Fishburne', '1961-07-30'),
(27, 'Carrie-Anne', 'Moss', '1967-08-21'),
(28, 'Marion', 'Cotillard', '1975-09-30'),
(29, 'Michael', 'Caine', '1933-03-14'),
(30, 'Clive', 'Owen', '1964-10-03'),
(31, 'Julianne', 'Moore', '1960-12-03'),
(32, 'Keira', 'Knightley', '1985-03-16'),
(33, 'Matthew', 'Macfadyen', '1974-04-17'),
(34, 'Natalie', 'Portman', '1981-06-09'),
(35, 'Hugo', 'Weaving', '1960-04-04'),
(36, 'Tom', 'Cruise', '1962-07-03'),
(37, 'Colin', 'Farrell', '1976-05-31'),
(38, 'Samantha', 'Morton', '1977-05-13'),
(39, 'Emily', 'Blunt', '1983-02-23'),
(40, 'Bill', 'Paxton', '1955-05-17'),
(41, 'Benicio', 'del Toro', '1967-02-19'),
(42, 'Timothée', 'Chalamet', '1995-12-27'),
(43, 'Zendaya', 'Coleman', '1996-09-01'),
(44, 'Rebecca', 'Ferguson', '1983-10-19'),
(45, 'Kyle', 'MacLAchlan', '1959-02-22'),
(46, 'Patrick', 'Stewart', '1940-07-13'),
(47, 'Sting', 'Sumner', '1951-10-02'),
(48, 'Ralph', 'Fiennes', '1962-12-22'),
(49, 'F Murray', 'Abraham', '1939-10-24'),
(50, 'Jim', 'Carrey', '1962-01-17'),
(51, 'Cameron', 'Diaz', '1972-08-30'),
(52, 'Marlon', 'Brando', '1924-04-03'),
(53, 'Al', 'Pacino', '1940-04-25'),
(54, 'Robert', 'De Niro', '1943-08-17'),
(55, 'Ray', 'Liotta', '1954-12-18'),
(56, 'Harrison', 'Ford', '1942-07-13'),
(57, 'Sean', 'Connery', '1930-08-25'),
(58, 'Alison', 'Doody', '1966-03-09'),
(59, 'Johnny', 'Depp', '1963-06-09'),
(60, 'Orlando', 'Bloom', '1977-01-13'),
(61, 'Elijah', 'Wood', '1981-01-21'),
(62, 'Ian', 'McKellen', '1939-01-25'),
(63, 'Viggo', 'Mortensen', '1958-10-20'),
(64, 'Cate', 'Blanchett', '1969-05-14'),
(65, 'Daniel', 'Radcliffe', '1989-07-23'),
(66, 'Rupert', 'Grint', '1988-08-24'),
(67, 'Emma', 'Watson', '1990-04-15'),
(68, 'Matthew', 'McConaughey', '1969-11-04'),
(69, 'Anne', 'Hathaway', '1982-11-12'),
(70, 'Jessica', 'Chastain', '1977-03-24'),
(71, 'Tom', 'Skerritt', '1933-08-25'),
(72, 'Sigourney', 'Weaver', '1949-10-08'),
(73, 'Vera', 'Farmiga', '1973-08-06'),
(74, 'Patrick', 'Wilson', '1973-07-03'),
(75, 'Tim', 'Allen', '1953-06-13'),
(76, 'Albert', 'Brooks', '1947-07-22'),
(77, 'Willem', 'Dafoe', '1955-07-22'),
(78, 'Ryan', 'Gosling', '1980-11-12'),
(79, 'Emma', 'Stone', '1988-11-06');

-- --------------------------------------------------------

--
-- Structure de la table `address`
--

CREATE TABLE `address` (
  `id_address` int(10) UNSIGNED NOT NULL,
  `street` varchar(100) DEFAULT NULL,
  `zipcode` varchar(15) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cart`
--

CREATE TABLE `cart` (
  `email` varchar(50) NOT NULL,
  `id_movie` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `category`
--

CREATE TABLE `category` (
  `id_category` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `category`
--

INSERT INTO `category` (`id_category`, `name`) VALUES
(1, 'Action'),
(2, 'Drama'),
(3, 'Comedy'),
(4, 'Crime'),
(5, 'Adventure'),
(6, 'Fantasy'),
(7, 'Science fiction'),
(8, 'Thriller'),
(9, 'Horror'),
(10, 'Animation'),
(11, 'Romance'),
(12, 'Mystery'),
(13, 'War'),
(14, 'Biography'),
(15, 'Documentary');

-- --------------------------------------------------------

--
-- Structure de la table `director`
--

CREATE TABLE `director` (
  `id_director` int(10) UNSIGNED NOT NULL,
  `firstname` varchar(50) DEFAULT 'Anonymous',
  `lastname` varchar(50) DEFAULT 'Anonymous',
  `birth_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `director`
--

INSERT INTO `director` (`id_director`, `firstname`, `lastname`, `birth_date`) VALUES
(1, 'Frank', 'Darabont', '1959-01-28'),
(2, 'Robert', 'Zemekis', '1951-05-14'),
(3, 'James', 'Cameron', '1954-08-16'),
(4, 'David', 'Fincher', '1962-08-28'),
(5, 'Ron', 'Howard', '1954-03-01'),
(6, 'Gabriele', 'Muccino', '1967-05-20'),
(7, 'Gus', 'Van Sant', '1952-07-24'),
(8, 'Roman', 'Polanski', '1933-08-18'),
(9, 'Christopher', 'Nolan', '1970-07-30'),
(10, 'Chad', 'Stahelski', '1968-09-20'),
(12, 'George', 'Miller', '1945-03-03'),
(13, 'Lana', 'Wachowski', '1965-06-21'),
(14, 'Lilly', 'Wachowski', '1967-12-29'),
(15, 'Alfonso', 'Cuaròn', '1961-11-26'),
(16, 'Joe', 'Wright', '1972-08-25'),
(17, 'James', 'McTeigue', '1967-12-29'),
(18, 'Steven', 'Spielberg', '1946-12-18'),
(19, 'Doug', 'Liman', '1965-07-24'),
(20, 'Denis', 'Villeneuve', '1967-10-03'),
(21, 'David', 'Lynch', '1946-01-20'),
(22, 'Wes', 'Anderson', '1969-05-01'),
(23, 'Chuck', 'Russel', '1952-05-09'),
(24, 'Francis', 'Ford Coppola', '1939-04-07'),
(25, 'Martin', 'Scorsese', '1942-11-17'),
(26, 'Gore', 'Verbinski', '1964-03-16'),
(27, 'Peter', 'Jackson', '1961-10-31'),
(28, 'Chris', 'Colombus', '1958-09-10'),
(29, 'Ridley', 'Scott', '1937-11-30'),
(30, 'James', 'Wan', '1977-02-26'),
(31, 'John', 'Lasseter', '1957-01-12'),
(32, 'Andrew', 'Stanton', '1965-12-03'),
(33, 'Damien', 'Chazelle', '1985-01-19');

-- --------------------------------------------------------

--
-- Structure de la table `is_in_category`
--

CREATE TABLE `is_in_category` (
  `id_movie` int(10) UNSIGNED NOT NULL,
  `id_category` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `is_in_category`
--

INSERT INTO `is_in_category` (`id_movie`, `id_category`) VALUES
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 1),
(11, 1),
(13, 1),
(14, 1),
(14, 7),
(15, 1),
(15, 7),
(16, 1),
(17, 2),
(18, 1),
(19, 1),
(19, 7),
(20, 1),
(21, 1),
(22, 1),
(22, 7),
(23, 1),
(23, 7),
(24, 3),
(25, 3),
(26, 4),
(27, 4),
(28, 5),
(31, 5),
(32, 5),
(32, 6),
(33, 6),
(34, 7),
(35, 8),
(36, 8),
(37, 1),
(37, 7),
(37, 9),
(38, 9),
(38, 14),
(39, 10),
(40, 10),
(41, 11);

-- --------------------------------------------------------

--
-- Structure de la table `is_in_purchase`
--

CREATE TABLE `is_in_purchase` (
  `id_movie` int(10) UNSIGNED NOT NULL,
  `id_purchase` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `movie`
--

CREATE TABLE `movie` (
  `id_movie` int(10) UNSIGNED NOT NULL,
  `title` varchar(50) DEFAULT NULL,
  `synopsis` text DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `duration` time DEFAULT NULL,
  `price` decimal(3,2) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `movie`
--

INSERT INTO `movie` (`id_movie`, `title`, `synopsis`, `release_date`, `duration`, `price`, `poster`) VALUES
(1, 'The Shawshank Redemption', 'The Shawshank Redemption is a 1994 American drama film written and directed by Frank Darabont, based on the 1982 Stephen King novella Rita Hayworth and Shawshank Redemption. The film tells the story of banker Andy Dufresne (Tim Robbins), who is sentenced to life in Shawshank State Penitentiary for the murders of his wife and her lover, despite his claims of innocence. Over the following two decades, he befriends a fellow prisoner, contraband smuggler Ellis \"Red\" Redding (Morgan Freeman), and becomes instrumental in a money laundering operation led by the prison warden Samuel Norton (Bob Gunton). William Sadler, Clancy Brown, Gil Bellows, and James Whitmore appear in supporting roles.', '1994-09-10', '02:22:00', 7.90, 'poster_6b02ff6d7f993.jpg'),
(2, 'Forrest Gump', 'Forrest Gump is a 1994 American comedy-drama film directed by Robert Zemeckis. An adaptation of the 1986 novel of the same name by Winston Groom, the film\'s screenplay was written by Eric Roth. It stars Tom Hanks in the title role, alongside Robin Wright, Gary Sinise, Mykelti Williamson, and Sally Field in lead roles. The film follows the life of an Alabama man named Forrest Gump (Hanks) and his experiences in the 20th-century United States.', '1994-06-23', '02:22:00', 9.00, 'poster_6b0301e761f13.jpg'),
(3, 'The Green Mile', 'The Green Mile is a 1999 American epic fantasy drama film written and directed by Frank Darabont and based on the 1996 novel by Stephen King. It stars Tom Hanks as a death row correctional officer during the Great Depression who witnesses supernatural events following the arrival of an enigmatic convict (Michael Clarke Duncan) at his facility.', '1999-12-10', '03:09:00', 8.00, 'poster_6b0303da06ef8.jpg'),
(4, 'Titanic', 'Titanic is a 1997 American historical romance film written and directed by James Cameron. Incorporating both historical and fictional aspects, it is based on accounts of the sinking of RMS Titanic in 1912. Leonardo DiCaprio and Kate Winslet star as members of different social classes who fall in love during the ship\'s ill-fated maiden voyage. The ensemble cast includes Billy Zane, Kathy Bates, Frances Fisher, Bernard Hill, Jonathan Hyde, Danny Nucci, David Warner and Bill Paxton.', '1997-12-19', '03:15:00', 6.00, 'poster_6b030500d1e80.jpg'),
(5, 'Fight Club', 'Fight Club is a 1999 American film directed by David Fincher starring Brad Pitt, Edward Norton, and Helena Bonham Carter. It is based on the 1996 novel Fight Club by Chuck Palahniuk. Norton plays the unnamed narrator, who is discontented with his white-collar job. He forms a \"fight club\" with a soap salesman, Tyler Durden (Pitt) and becomes embroiled with an impoverished but beguiling woman, Marla Singer (Bonham Carter).', '1999-09-15', '02:19:00', 8.00, 'poster_6b03061fb421b.jpg'),
(6, 'A Beautiful Mind', 'A Beautiful Mind is a 2001 American biographical drama film about the mathematician John Nash who won a Nobel Memorial Prize in Economic Sciences. Nash\'s character was played by actor Russell Crowe. The film was directed by Ron Howard and based on a screenplay by Akiva Goldsman, who adapted the 1998 biography by Sylvia Nasar. In addition to Crowe, the film\'s cast features Ed Harris, Jennifer Connelly, Paul Bettany, Adam Goldberg, Judd Hirsch, Josh Lucas, Anthony Rapp, and Christopher Plummer in supporting roles. The story follows Nash\'s life and career as he struggles with the impact schizophrenia had on him.', '2001-12-13', '02:15:00', 5.00, 'poster_6b030718f0f35.jpg'),
(7, 'The Pursuit of Happyness', 'The Pursuit of Happyness is a 2006 American biographical drama film directed by Gabriele Muccino and starring Will Smith as Chris Gardner, a homeless salesman. Smith\'s son Jaden Smith co-stars, making his film debut as Gardner\'s son, Christopher Jr. The screenplay by Steven Conrad is based on the best-selling 2006 memoir of the same name written by Gardner with Quincy Troupe. It is based on Gardner\'s nearly one-year struggle being homeless.[2] The intentional misspelling of the film\'s title comes from a mural that Gardner sees on the wall outside the daycare facility his son attended.', '2006-12-15', '01:57:00', 6.00, 'poster_6b03083950542.jpg'),
(8, 'Good Will Hunting', 'Good Will Hunting is a 1997 American drama film directed by Gus Van Sant and written by Ben Affleck and Matt Damon. It stars Damon, Affleck, Robin Williams, Stellan Skarsgård, and Minnie Driver, with Casey Affleck and Cole Hauser in supporting roles. Set in Boston, the film follows Will Hunting (Damon), a troubled but self-taught genius working as a janitor at MIT, whose talent is discovered by professor Gerald Lambeau (Skarsgård). To avoid jail, Will agrees to study under Lambeau while attending therapy with psychologist Sean Maguire (Williams), which forces him to confront his past and his relationships, including with Harvard student Skylar (Driver).', '1997-12-05', '02:06:00', 9.00, 'poster_6b030940139e9.jpg'),
(9, 'The Pianist', 'The Pianist is a 2002 epic biographical historical drama film co-produced and directed by Roman Polanski, with a script by Ronald Harwood, and starring Adrien Brody.[6] It is based on the autobiographical book The Pianist (1946), a memoir by the Polish-Jewish pianist, composer and Holocaust survivor Władysław Szpilman.[7] The film was a co-production by France, the United Kingdom, Germany and Poland.', '2002-05-24', '02:29:00', 8.00, 'poster_6b030b456d27d.jpg'),
(10, 'The Dark Knight', 'The Dark Knight is a 2008 superhero film directed by Christopher Nolan, who co-wrote the screenplay with his brother Jonathan. Based on the DC Comics superhero Batman, it is the sequel to Batman Begins (2005), and the second installment in The Dark Knight trilogy. The plot follows the vigilante Batman, police lieutenant Jim Gordon, and district attorney Harvey Dent, who form an alliance to dismantle organized crime in Gotham City. Their efforts are derailed by the Joker, an anarchistic mastermind who seeks to test how far Batman will go to save the city from chaos. The cast includes Christian Bale, Michael Caine, Heath Ledger, Gary Oldman, Aaron Eckhart, Maggie Gyllenhaal, and Morgan Freeman.', '2008-07-14', '02:32:00', 7.00, 'poster_6b030e76eaa53.jpg'),
(11, 'John Wick', 'John Wick is a 2014 American action thriller film directed by Chad Stahelski[i] and written by Derek Kolstad. Keanu Reeves stars as John Wick, a legendary hitman who comes out of retirement to seek revenge against the men who killed his dog, a final gift from his recently deceased wife. The film also stars Michael Nyqvist, Alfie Allen, Adrianne Palicki, Bridget Moynahan, Dean Winters, Ian McShane, John Leguizamo, and Willem Dafoe.', '2014-10-24', '01:41:00', 7.20, 'poster_6b030fdf9ed19.jpg'),
(13, 'Mad Max: Fury Road', 'Mad Max: Fury Road is a 2015 Australian[4] post-apocalyptic action film co-written, co-produced and directed by George Miller, who collaborated with Brendan McCarthy and Nico Lathouris on the screenplay. The fourth instalment in the Mad Max franchise, it was produced by Village Roadshow Pictures and Kennedy Miller Mitchell, and distributed by Roadshow Entertainment in Australia and by Warner Bros. Pictures internationally.[9] The film stars Tom Hardy and Charlize Theron, with Nicholas Hoult, Hugh Keays-Byrne (in his final film role), Josh Helman, Nathan Jones, Rosie Huntington-Whiteley, Riley Keough, Zoë Kravitz, Abbey Lee, and Courtney Eaton. Set in a post-apocalyptic desert wasteland where petrol and water are scarce commodities, it follows Max Rockatansky (Hardy), who joins forces with Imperator Furiosa (Theron) against warlord Immortan Joe (Keays-Byrne) and his army, leading to a lengthy road battle.', '2015-05-15', '02:00:00', 8.20, 'poster_6b0311bac1da1.jpg'),
(14, 'The Matrix', 'The Matrix is a 1999 science fiction–action film written and directed by the Wachowskis.[a] The first installment in the Matrix film series, it stars Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss, Hugo Weaving, and Joe Pantoliano. The film follows a disillusioned computer hacker Neo (Reeves) who discovers that the life he knows is an elaborate deception created by intelligent machines. He is recruited by underground insurgents Morpheus (Fishburne) and Trinity (Moss), to join the rebellion against the machines.', '1999-10-24', '02:16:00', 9.10, 'poster_6b0315e9541cb.jpg'),
(15, 'Inception', 'Inception is a 2010 science fiction heist film written and directed by Christopher Nolan, who also produced it with his wife Emma Thomas. The film stars Leonardo DiCaprio as a professional thief who steals information by infiltrating his targets\' subconscious. He is offered a chance to have his criminal history erased as payment for implanting an idea into a target\'s subconscious. The ensemble cast includes Ken Watanabe, Joseph Gordon-Levitt, Marion Cotillard, Elliot Page,[a] Tom Hardy, Cillian Murphy, Tom Berenger, Dileep Rao, and Michael Caine.', '2010-07-16', '02:28:00', 6.00, 'poster_6b031741458fc.jpg'),
(16, 'Children of Men', 'Children of Men is a 2006 dystopian action thriller film[4][5][6][7] directed and co-written by Alfonso Cuarón. The screenplay, based on P. D. James\' 1992 novel The Children of Men, was credited to five writers, with Clive Owen making additional, uncredited contributions. The film is set in 2027, when two decades of human infertility have left human civilisation on the brink of collapse. Asylum seekers seek sanctuary in the United Kingdom, where they are subjected to detention, deportation and execution by the government. Owen plays civil servant Theo Faron, who tries to help refugee Kee (Clare-Hope Ashitey) escape the chaos. Children of Men also stars Julianne Moore, Chiwetel Ejiofor, Pam Ferris, Charlie Hunnam, and Sir Michael Caine.', '2006-11-22', '01:49:00', 8.00, 'poster_6b03188c26c5f.jpg'),
(17, 'Pride and Prejudice', 'Pride and Prejudice is a 2005 period romance film directed by Joe Wright, in his feature directorial debut, based on the 1813 novel by Jane Austen. The film features five sisters from an English family of landed gentry as they deal with issues of marriage, morality, and misconceptions. Keira Knightley stars as Elizabeth Bennet, while Matthew Macfadyen plays Mr Darcy, who falls in love with her.', '2005-09-16', '02:07:00', 9.99, 'poster_6b031e0ba1517.jpg'),
(18, 'V for Vendetta', 'V for Vendetta is a 2005 dystopian film directed by James McTeigue from a screenplay by the Wachowskis.[a] Serving as McTeigue\'s directorial debut, it is based on the 1988–89 graphic novel V for Vendetta created by Alan Moore and David Lloyd. The cast includes Natalie Portman, Hugo Weaving, Stephen Rea and John Hurt. The film, which is set in a future where a fascist totalitarian regime has subjugated the United Kingdom, centres on V (Weaving), a masked vigilante who attempts to ignite a revolution, and Evey Hammond (Portman), a young woman caught up in V\'s plot.', '2005-12-11', '02:13:00', 8.40, 'poster_6b031f5642f1d.jpg'),
(19, 'Minority Report', 'In 2054, a \"Precrime\" pilot program is running in Washington, D.C. in the United States. Three clairvoyant individuals known as \"precognitives\" or \"precogs\" receive psychic visions about imminent homicides. Police detectives use information from the visions to apprehend would-be perpetrators before they can commit a crime. Those arrested are put into a coma and imprisoned indefinitely. Although Precrime has eliminated nearly all premeditated murders during its six-year existence, impulsive killings are still attempted, giving the police only a short time to act.', '2002-06-17', '02:25:00', 7.10, 'poster_6b032111b6ad9.jpg'),
(20, 'Edge of Tomorrow', 'In 2015, an alien race known as \"Mimics\" lands in Germany and swiftly conquers much of continental Europe, killing millions. By 2020, humanity has formed a global military alliance, the United Defense Force (UDF), to combat the Mimics. However, victory remained elusive until the recent Battle of Verdun, which was secured by the celebrated war hero Sergeant Rita Vrataski.', '2014-05-28', '01:53:00', 8.00, 'poster_6b03223435634.jpg'),
(21, 'Sicario', 'Sicario is a 2015 American action crime thriller film directed by Denis Villeneuve, written by Taylor Sheridan in his screenwriting debut and starring Emily Blunt, Benicio del Toro, and Josh Brolin. The film follows a principled FBI special agent who is enlisted by a government task force to bring down the leader of a powerful and brutal Mexican drug cartel. Sicario was selected to compete for the Palme d\'Or at the 2015 Cannes Film Festival. It began a limited release in the United States on September 18, 2015, followed by a nationwide release on October 2, 2015.', '2015-05-19', '02:01:00', 7.80, 'poster_6b032333bd525.jpg'),
(22, 'Dune (2021)', 'Dune (titled on-screen as Dune: Part One) is a 2021 American epic space opera film co-produced and directed by Denis Villeneuve, who co-wrote the screenplay with Jon Spaihts and Eric Roth. It is the first of a two-part adaptation of the 1965 novel by Frank Herbert and the first installment in Villeneuve\'s Dune film trilogy. The cast includes Timothée Chalamet, Rebecca Ferguson, Oscar Isaac, Josh Brolin, Stellan Skarsgård, Dave Bautista, Stephen McKinley Henderson, Zendaya, Chang Chen, Sharon Duncan-Brewster, Charlotte Rampling, Jason Momoa, and Javier Bardem. Set in the distant future, the film follows Paul Atreides (Chalamet) as his family, the aristocratic House Atreides, is thrust into a war for the inhospitable desert planet Arrakis.', '2021-09-03', '02:35:00', 8.90, 'poster_6b0324d92979a.jpg'),
(23, 'Dune (1984)', 'In the year 10,191, the known universe is ruled by the Padishah Emperor Shaddam IV. The most valuable substance in the empire is the spice melange, which extends life and expands consciousness. The spice also allows the Spacing Guild to fold space, allowing safe, instantaneous interstellar travel. The Guild\'s leader demands Shaddam clarify a conspiracy that could jeopardize spice production. Shaddam reveals that he has transferred power and control of the planet Arrakis, the only source of the spice, to House Atreides from their archenemies, House Harkonnen. However, once the Atreides arrive, the Harkonnens will eliminate them with aid from Shaddam\'s own Sardaukar troops. Shaddam fears the Atreides due to reports of a secret army that they are amassing.', '1984-12-03', '02:17:00', 8.10, 'poster_6b03264be203e.jpg'),
(24, 'The Grand Budapest Hotel', 'In a cemetery in the former nation of Zubrowka,[a] a young woman visits the shrine of an author with a copy of his book The Grand Budapest Hotel. The book, written in 1985, recounts a visit the author made in 1968 to the eponymous hotel, which was once a famous resort but had by then fallen on hard times. During his stay, he struck up a friendship with the hotel\'s proprietor, Zero Moustafa, who told him his rags to riches story over dinner.', '2014-02-06', '01:40:00', 5.50, 'poster_6b0328c60e983.jpg'),
(25, 'The Mask', 'In Edge City, insecure bank teller Stanley Ipkiss is frequently ridiculed by everyone except for his co-worker and best friend, Charlie Schumaker. Meanwhile, gangster Dorian Tyrell plots to overthrow his boss, Niko, who owns the Coco Bongo nightclub. One day, Tyrell sends his singer-girlfriend, Tina Carlyle, into the bank to record its layout for an upcoming robbery. Stanley is attracted to Tina and she seemingly reciprocates.\r\n\r\nAfter being denied entrance to the Coco Bongo to watch Tina perform, Stanley\'s faulty loaner car breaks down during his drive home, leaving him stuck at a harbor\'s bridge. After noticing what he thinks is a humanoid figure in the river, he jumps into the water to save them. His attempt at heroism leads him to discover it is actually just a pile of garbage, he begins to sift through it, tossing it all around which leads to him uncovering and discovering the titular wooden mask. He is soon confronted by confused onlookers but he lies to them and says he had dropped the mask and went to retrieve it. He takes the mask home and tries it on, transforming him into a green-faced trickster titularly named \"The Mask\", who can cartoonishly alter himself and his surroundings at will. With newfound confidence, Stanley indulges in a comical rampage through the city, humiliating several of his tormentors, including his temperamental landlady and the mechanics who gave him the faulty car. Meanwhile, Niko learns of Tyrell\'s plans and warns him to leave Edge City in a week or face his wrath.', '1994-07-29', '01:41:00', 9.50, 'poster_6b0329b9eeeb4.jpg'),
(26, 'The godfather', 'In the mid-1940s, Michael Corleone is a World War II veteran and the youngest son of Don Vito Corleone. Vito is head of the Corleone mafia family and runs it with his eldest son Santino a.k.a. Sonny and adopted son Tom Hagen, a lawyer who is the family\'s consigliere. At his sister Connie\'s wedding to Carlo Rizzi, Michael introduces his family to his girlfriend, Kay Adams. Michael tells Kay stories of his family but makes it clear that he wants no part in his family\'s business.', '1972-03-14', '02:55:00', 7.60, 'poster_6b032b46ad524.jpg'),
(27, 'Goodfellas', 'In 1955, teenager Henry Hill becomes enamored of the criminal life and Mafia presence in East New York, a working class Italian American neighborhood in Brooklyn, New York City. He begins working for local caporegime Paulie Cicero and his associates Jimmy Conway, an Irish American truck hijacker and gangster, and Tommy DeVito, a fellow juvenile delinquent predisposed to violence. Henry begins as a fence for Jimmy, gradually working his way up to more serious crimes.\r\nIn 1965, Henry starts dating Karen Friedman, a Jewish American woman who is initially confused by Henry\'s criminal activities. She is soon seduced by Henry\'s glamorous lifestyle and marries him despite the disapproval of her parents. Henry, Tommy, and Jimmy manage to excel in carjacking and stealing cargo trucks from JFK Airport, and eventually, they commit the Air France robbery in 1967.', '1990-09-09', '02:26:00', 9.99, 'poster_6b032c3169974.jpg'),
(28, 'Indiana Jones and the Last Crusade', 'In 1912, Boy Scout Indiana Jones lives with his father Henry Jones Sr. in Moab, Utah. One day, while exploring caves on an excursion with his scout troop, Indy takes a crucifix owned by Francisco Vázquez de Coronado from a group of graverobbers led by a man named Garth, and after a brief chase on horseback and aboard a circus train, Indiana flees to his home, where Garth and his men find him and confiscate the crucifix with the help of the local sheriff. Garth, however, admits his respect for the scrappy young man, and gives him his fedora before leaving.\r\n\r\nIn 1938, Indiana successfully takes back the crucifix from the employer of the graverobbers off the Portuguese coast. After returning to his university classroom in the United States, Indiana learns his father has disappeared while searching for the Holy Grail and Henry\'s home was ransacked. Walter Donovan, his father\'s financial backer, tasks Indiana with finding both Henry and the Grail. Indiana receives a package containing Henry\'s diary, which includes his research on the Grail, and travels to Venice alongside Marcus Brody to meet Henry\'s associate Dr. Elsa Schneider. Beneath the library where Henry was last seen, Indiana and Elsa discover a catacomb containing an inscribed shield which reveals that the path to the Grail begins in Alexandretta. The two are subsequently attacked by a mysterious group who reveal themselves to be the secret Brotherhood of the Cruciform Sword, dedicated to protecting the Grail. After saving the group\'s leader Kazim, Indiana learns that Henry is being held at Brunwald Castle in Austria. Indiana entrusts Marcus with a map from the diary detailing a route to the Grail and sends him to Alexandretta to rendezvous with their old friend Sallah. Discovering their rooms have been ransacked, Indiana reveals the diary\'s existence to Elsa before they sleep together.', '1989-05-24', '02:07:00', 8.90, 'poster_6b032d8668f18.jpg'),
(31, 'Pirates of the Caribbean: The Curse of the Black P', 'In the early 18th century, Governor Weatherby Swann and his daughter Elizabeth sail aboard HMS Dauntless, captained by Lieutenant Norrington. They encounter a shipwreck and rescue a boy, Will Turner. Elizabeth notices a gold medallion around Will\'s neck and takes it while he is unconscious, before seeing a ghostly ship sailing away. Eight years later in Port Royal, Jamaica, Captain Norrington is being promoted to commodore while Will works as a blacksmith. A pirate captain named Jack Sparrow arrives in Port Royal seeking a ship.\r\n\r\nNorrington proposes to Elizabeth atop a cliff, but she faints and falls into the ocean due to her tight-fitting corset, causing the medallion she is carrying to emit a pulse. Jack rescues Elizabeth and discovers the medallion. Governor Swann orders Jack\'s execution after he is identified as a pirate, but Jack flees into Will\'s smithy, where he is caught after Will duels him to a stalemate.', '2003-06-28', '02:23:00', 8.50, 'poster_6b03319d8003c.jpg'),
(32, 'The Lord of the Rings: The Fellowship of the Ring', 'In the Second Age of Middle-earth, the lords of Elves, Dwarves, and Men each receive Rings of Power. Unbeknownst to them, the Dark Lord Sauron forges the One Ring, imbuing it with his power to control the other Rings and conquer Middle-earth. An alliance of Men and Elves battles Sauron\'s forces in Mordor. Isildur of Gondor severs Sauron\'s finger, vanquishing him and returning him to spirit form, marking the beginning of the Third Age. The Ring corrupts Isildur, who takes it and is later killed by Orcs. The Ring is lost in a river for 2,500 years until Gollum finds it and possesses it for five centuries, until it abandons him and a hobbit named Bilbo Baggins finds it.\r\n\r\nDecades later, Bilbo celebrates his 111th birthday in the Shire with his old friend, the wizard Gandalf the Grey. He leaves the Shire for one last adventure and passes on his inheritance, including the Ring, to his nephew Frodo. Gandalf investigates the Ring, learns its true nature, and discovers that Sauron captured Gollum, who revealed two words during interrogation: \"Shire\" and \"Baggins\". Gandalf warns Frodo to leave the Shire. As Frodo departs with his gardener friend, Samwise Gamgee, Gandalf travels to Isengard to consult with the wizard Saruman. Saruman reveals Sauron has dispatched his nine Nazgûl servants to retrieve the Ring. Gandalf immediately tries to flee to warn Frodo, but Saruman, who is revealed to be allied with Sauron, imprisons him.', '2001-12-10', '02:58:00', 9.99, 'poster_6b03333c7306c.jpg'),
(33, 'Harry Potter and the Sorcerer\'s Stone', 'Orphaned as a baby in 1981, Harry Potter is entrusted to his only living relatives, the Dursley family that is not related to the wizarding world, by Professor Albus Dumbledore, Professor Minerva McGonagall, and key keeper Rubeus Hagrid from Hogwarts School of Witchcraft and Wizardry. Due to their hatred of the wizarding world, the Dursleys keep Harry unaware of magic until his eleventh birthday approaches in 1991, when their home is flooded with letters addressed to Harry, informing him he has been accepted to study magic at Hogwarts. As the Dursleys intercept the letters, Hagrid is sent to fetch Harry. Harry subsequently purchases school supplies with Hagrid at Diagon Alley, where he learns he is celebrated for surviving the dark wizard Lord Voldemort, who seemingly perished after murdering Harry\'s parents for working against him and left him with only a lightning bolt-shaped scar.\r\n\r\nHarry journeys to Hogwarts aboard the Hogwarts Express, where he meets Ron Weasley and Hermione Granger. Upon arrival, the first-year students are sorted into four houses: Harry, Ron, and Hermione join Gryffindor, while the haughty Draco Malfoy goes to Slytherin, known for producing dark wizards. As they begin learning about magic and exploring Hogwarts, the three accidentally wander onto a forbidden corridor on the third floor, guarded by a giant three-headed dog named Fluffy; they subsequently question what it could be guarding. They also question how one would acquire a three-headed dog.', '2001-11-16', '01:32:00', 7.20, 'poster_6b033495c5186.jpg'),
(34, 'Interstellar', 'In the near future, humanity faces extinction due to dust storms and widespread crop blights. Joseph Cooper, a widowed former NASA test pilot, works as a farmer and raises his children, Murphy \"Murph\" and Tom, with his father-in-law Donald. Following a dust storm, Cooper and Murph discover that dust patterns in Murph\'s room, which she had attributed to a ghost, result from a gravitational anomaly. Cooper recognizes the patterns as binary code specifying coordinates, which lead him and Murph to a secret NASA facility headed by Professor John Brand.\r\n\r\nBrand explains that 48 years earlier, a wormhole appeared near Saturn, apparently placed there by an unknown intelligence, leading to a system in another galaxy with 12 potentially habitable planets located near a black hole named Gargantua. Volunteers of the Lazarus expedition had previously traveled through the wormhole to evaluate the planets, with three—Miller, Mann, and Edmunds—reporting back desirable results.\r\n\r\nCooper is enlisted to pilot the Endurance spacecraft through the wormhole as part of a mission to colonize a habitable planet with 5,000 frozen embryos and ensure humanity\'s survival. Meanwhile, Professor Brand would continue his work on solving a gravity equation, the solution of which would enable construction of a spacecraft for an exodus from Earth. Cooper accepts against Murph\'s wishes and promises to return. When she refuses to see him off, he leaves her his wristwatch to compare their relative time when he returns.', '2014-10-26', '02:49:00', 8.00, 'poster_6b0335eb680ac.jpg'),
(35, 'Se7en', 'In a city overcome with violent crime and corruption, disillusioned police Detective Lieutenant William Somerset is one week from retirement. He is partnered with David Mills, a young, short-tempered, idealistic detective who recently relocated to the city with his wife, Tracy.\r\n\r\nOn Monday, Somerset and Mills investigate an obese man who was forced to eat until his stomach burst, killing him. Somerset finds the word \"gluttony\" written on a wall. Somerset, considering the case too extreme for his last investigation, asks to be reassigned, but his request is denied. The following day, another victim, who had been forced to cut a pound of flesh from his body, is found; the crime scene is marked \"greed\". Clues at the scene lead Somerset and Mills to the sloth victim, a drug-dealing pederast whom they find emaciated and restrained to a bed. Photographs reveal the victim was restrained for precisely one year. Somerset surmises the murders are based on the Christian concept of the seven deadly sins.', '1995-09-22', '02:07:00', 8.60, 'poster_6b03369a90724.jpg'),
(36, 'Shutter Island', 'In 1954, U.S. Marshal Edward \"Teddy\" Daniels and his new partner Chuck Aule travel to Ashecliffe Hospital for the criminally insane on Shutter Island in Boston Harbor. They are investigating the disappearance of Rachel Solando, a patient of the hospital who had killed her three children by drowning.\r\n\r\nThe staff, led by psychiatrist John Cawley and his colleague Jerimiah Naehring, appear uncooperative. The marshals learn that Lester Sheehan, the doctor who was treating Solando, left the island on vacation immediately after Solando disappeared. Teddy experiences migraines and flashbacks of his time as a U.S. soldier in the liberation of Dachau, as well as vivid dreams of his wife Dolores, who was killed in a fire in their building set by pyromaniac Andrew Laeddis. Teddy tells Chuck he took this case to find Laeddis, who he believes is a patient. Solando suddenly resurfaces, but believes Teddy is her husband.', '2010-02-13', '02:18:00', 6.50, 'poster_6b03374c43c99.jpg'),
(37, 'Alien', 'The commercial space tug Nostromo is returning to Earth with a seven-member crew in stasis: captain Dallas, executive officer Kane, warrant officer Ripley, navigator Lambert, science officer Ash, and engineers Parker and Brett, along with the ship\'s cat, Jones. The ship\'s computer, \"Mother\", detects a transmission from a nearby exomoon and wakes the crew. Following company policy to investigate transmissions indicating intelligent life, they leave their payload in orbit and land on the surface, but the ship is damaged. Dallas, Kane, and Lambert discover that the transmission comes from a derelict alien vessel. Inside is a giant, fossilized alien corpse with a hole in its torso. Meanwhile, Mother partially deciphers the transmission, which Ripley determines is a warning beacon and not an SOS as initially thought.\r\n\r\nKane enters a chamber containing hundreds of large eggs. When he touches one, an arthropod-like life form springs out, penetrates his helmet, and attaches to his face. Back at the Nostromo, Ripley refuses to allow them aboard, citing quarantine regulations, but Ash disobeys her. While the engineers work on ship repairs, Ash attempts to extricate the creature from Kane\'s face but stops when he discovers that its highly corrosive acidic blood could harm Kane and damage the ship\'s hull. The creature eventually detaches itself and dies. After the crew returns to space, Kane awakens and seems well. During a final crew meal before returning to stasis, he suddenly chokes and convulses as a small alien creature bursts from his chest and escapes into the ship.', '1979-05-25', '01:56:00', 8.90, 'poster_6b03387e4d209.jpg'),
(38, 'The Conjuring', 'In 1968, renowned demonologists Ed and Lorraine Warren investigate the Annabelle case, in which friends Debbie and Camilla have a possessed doll. They allowed a spirit, who claimed to be a seven-year-old girl named Annabelle Higgins, to possess the doll, and the hauntings became increasingly disturbing. The Warrens explain that the doll was never possessed; it was only a conduit for a demonic spirit whose goal was to possess one of the friends.\r\n\r\nThree years later, in 1971, Roger and Carolyn Perron move into a farmhouse in Harrisville, Rhode Island, with their five daughters: Andrea, Nancy, Christine, Cindy, and April. Their dog, Sadie, refuses to enter the house. The family discovers a boarded-up cellar in the house and paranormal events occur within the first few nights. Every clock in the house stops at 3:07 a.m. Carolyn awakens with new bruises each morning, and Sadie is found dead in the yard. Carolyn and Christine both encounter a malevolent spirit.\r\n\r\nCarolyn contacts the Warrens, who conduct an initial investigation, during which Lorraine, a clairvoyant, sees that a dark entity has latched on to the family so that even leaving the house will not free them. To gather evidence, they place cameras and bells around the house with the help of their assistant Drew Thomas and police officer Brad Hamilton. Research reveals that the house once belonged to an accused witch and Satanist named Bathsheba Sherman (a relative of Mary Towne Eastey), who sacrificed her week-old baby to the devil and killed herself in 1863 at 3:07 in the morning after cursing all who take her land. There have since been reports of numerous murders and suicides through the years in the houses that were built on the land.', '2013-07-19', '01:52:00', 5.30, 'poster_6b033992a3ddf.jpg'),
(39, 'Toy Story', 'In a world where toys are sentient but pretend to be lifeless around humans, a group of toys, led by Sheriff Woody, are preparing to move to a new house with their young owner, Andy Davis, and his family. During the party for Andy\'s sixth birthday, the toys become concerned that Andy might receive a new toy that will replace them. Andy receives a Buzz Lightyear action figure, who believes that he is an actual Space Ranger and does not know that he is a toy. Buzz impresses the others with his electronic features and becomes Andy\'s new favorite toy, much to Woody\'s jealousy.\r\n\r\nTwo days before the move, Andy\'s family plans to have dinner at Pizza Planet, and Andy is allowed to bring one toy along. To ensure Andy brings him instead of Buzz, Woody attempts to trap Buzz behind Andy\'s desk, but accidentally knocks him out the window instead. Believing Woody pushed Buzz on purpose, the other toys rebel against Woody until Andy takes him into the car, with Buzz following. When the car stops at a gas station, Buzz furiously confronts Woody. The two fight, fall out of the car, and are left behind, but then manage to hitch a ride on a Pizza Planet delivery truck. At Pizza Planet, Buzz mistakes a claw machine for a rocket and climbs in, pursued by Woody. Sid Phillips, Andy\'s sadistic next-door neighbor, grabs Woody and Buzz with the claw and takes them to his house, where they encounter his mutant toys, made from parts of toys Sid has destroyed.', '1995-11-19', '01:21:00', 8.90, 'poster_6b033a72202cb.jpg'),
(40, 'Finding Nemo', 'Marlin and Coral, a clownfish couple who are waiting for their eggs to hatch, live on the edge of the Great Barrier Reef. After a barracuda knocks Marlin unconscious, Marlin awakens to find Coral and all but one of the eggs gone. Marlin names the surviving child Nemo and vows to keep him safe.\r\n\r\nYears later, Marlin and Nemo live in a secluded sea anemone. Nemo is eager to start school and explore the outside world; however Marlin remains anxious and hyperprotective of his son. While dropping Nemo off at school, Marlin warns the teacher of Nemo\'s deformed pelvic fin. After discovering Nemo\'s class will be visiting the \"drop-off\", where the reef meets the open sea, Marlin panics and tries to withdraw Nemo from school. Nemo defiantly swims to a nearby speedboat to prove his independence and is captured by a pair of scuba divers.', '2003-05-18', '01:40:00', 8.10, 'poster_6b033b5850ab9.jpg'),
(41, 'La La Land', 'While stuck in Los Angeles traffic (\"Another Day of Sun\"), jazz pianist Sebastian \"Seb\" Wilder has a moment of road rage directed at aspiring actress Amelia \"Mia\" Dolan. After a hard day at work, Mia\'s next audition goes awry because the casting director takes a phone call during an emotional scene. That night, her roommates take her to a lavish party in the Hollywood Hills, promising her that it could jump-start her career (\"Someone in the Crowd\"). After her car is towed, she walks home in disappointment.\r\n\r\nDuring a gig at a restaurant, Seb slips into jazz improvisation despite the owner\'s warning to only play traditional Christmas pieces. Mia hears him playing as she passes by. Moved, she enters the restaurant and observes Seb being fired for his disobedience. Mia attempts to compliment him as he storms out, but he roughly shoulders past her. Months later, she runs into Seb at a party where he plays in a 1980s pop cover band. Mia requests that Seb play \"I Ran\" for her. After the gig, they walk to their cars and lament wasting the night on each other (\"A Lovely Night\"), despite their clear chemistry.', '2016-08-31', '02:08:00', 9.10, 'poster_6b033c6dc8be0.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `play`
--

CREATE TABLE `play` (
  `id_movie` int(10) UNSIGNED NOT NULL,
  `id_actor` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `play`
--

INSERT INTO `play` (`id_movie`, `id_actor`) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 4),
(2, 5),
(3, 3),
(3, 6),
(4, 7),
(4, 8),
(5, 9),
(5, 10),
(6, 11),
(6, 12),
(7, 13),
(7, 14),
(8, 15),
(8, 16),
(8, 17),
(9, 18),
(9, 19),
(10, 2),
(10, 20),
(11, 21),
(13, 24),
(13, 25),
(14, 21),
(14, 26),
(14, 27),
(15, 7),
(15, 24),
(15, 28),
(15, 29),
(16, 29),
(16, 30),
(16, 31),
(17, 32),
(17, 33),
(18, 34),
(18, 35),
(19, 36),
(19, 37),
(19, 38),
(20, 36),
(20, 39),
(20, 40),
(21, 39),
(21, 41),
(22, 42),
(22, 43),
(22, 44),
(23, 45),
(23, 46),
(23, 47),
(24, 18),
(24, 48),
(24, 49),
(25, 50),
(25, 51),
(26, 52),
(26, 53),
(27, 54),
(27, 55),
(28, 56),
(28, 57),
(28, 58),
(31, 32),
(31, 59),
(31, 60),
(32, 35),
(32, 60),
(32, 61),
(32, 62),
(32, 63),
(32, 64),
(33, 65),
(33, 66),
(33, 67),
(34, 68),
(34, 69),
(34, 70),
(35, 2),
(35, 9),
(36, 7),
(37, 71),
(37, 72),
(38, 73),
(38, 74),
(39, 3),
(39, 75),
(40, 76),
(40, 77),
(41, 78),
(41, 79);

-- --------------------------------------------------------

--
-- Structure de la table `purchase`
--

CREATE TABLE `purchase` (
  `id_purchase` int(10) UNSIGNED NOT NULL,
  `date_purchase` datetime DEFAULT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `realise`
--

CREATE TABLE `realise` (
  `id_movie` int(10) UNSIGNED NOT NULL,
  `id_director` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `realise`
--

INSERT INTO `realise` (`id_movie`, `id_director`) VALUES
(1, 1),
(2, 2),
(3, 1),
(4, 3),
(5, 4),
(6, 5),
(7, 6),
(8, 7),
(9, 8),
(10, 9),
(11, 10),
(13, 12),
(14, 13),
(14, 14),
(15, 9),
(16, 15),
(17, 16),
(18, 17),
(19, 18),
(20, 19),
(21, 20),
(22, 20),
(23, 21),
(24, 22),
(25, 23),
(26, 24),
(27, 25),
(28, 18),
(31, 26),
(32, 27),
(33, 28),
(34, 9),
(35, 4),
(36, 25),
(37, 29),
(38, 30),
(39, 31),
(40, 32),
(41, 33);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `email` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `id_address` int(10) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`email`, `password`, `username`, `firstname`, `lastname`, `birth_date`, `id_address`) VALUES
('administrator@database.com', '$2y$10$ZLZMX3sPEuTJysUNvGbl8eRCaS/lch5KbYepmmXQWVlWQI7yum98K', 'admin', NULL, NULL, NULL, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actor`
--
ALTER TABLE `actor`
  ADD PRIMARY KEY (`id_actor`);

--
-- Index pour la table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id_address`);

--
-- Index pour la table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`email`,`id_movie`),
  ADD KEY `id_movie` (`id_movie`);

--
-- Index pour la table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id_category`);

--
-- Index pour la table `director`
--
ALTER TABLE `director`
  ADD PRIMARY KEY (`id_director`);

--
-- Index pour la table `is_in_category`
--
ALTER TABLE `is_in_category`
  ADD PRIMARY KEY (`id_movie`,`id_category`),
  ADD KEY `id_category` (`id_category`);

--
-- Index pour la table `is_in_purchase`
--
ALTER TABLE `is_in_purchase`
  ADD PRIMARY KEY (`id_movie`,`id_purchase`),
  ADD KEY `id_purchase` (`id_purchase`);

--
-- Index pour la table `movie`
--
ALTER TABLE `movie`
  ADD PRIMARY KEY (`id_movie`);

--
-- Index pour la table `play`
--
ALTER TABLE `play`
  ADD PRIMARY KEY (`id_movie`,`id_actor`),
  ADD KEY `id_actor` (`id_actor`);

--
-- Index pour la table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`id_purchase`),
  ADD KEY `email` (`email`);

--
-- Index pour la table `realise`
--
ALTER TABLE `realise`
  ADD PRIMARY KEY (`id_movie`,`id_director`),
  ADD KEY `id_director` (`id_director`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`email`),
  ADD KEY `id_address` (`id_address`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `actor`
--
ALTER TABLE `actor`
  MODIFY `id_actor` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT pour la table `address`
--
ALTER TABLE `address`
  MODIFY `id_address` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `category`
--
ALTER TABLE `category`
  MODIFY `id_category` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `director`
--
ALTER TABLE `director`
  MODIFY `id_director` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT pour la table `movie`
--
ALTER TABLE `movie`
  MODIFY `id_movie` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT pour la table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `id_purchase` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`email`) REFERENCES `user` (`email`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`id_movie`) REFERENCES `movie` (`id_movie`);

--
-- Contraintes pour la table `is_in_category`
--
ALTER TABLE `is_in_category`
  ADD CONSTRAINT `is_in_category_ibfk_1` FOREIGN KEY (`id_movie`) REFERENCES `movie` (`id_movie`),
  ADD CONSTRAINT `is_in_category_ibfk_2` FOREIGN KEY (`id_category`) REFERENCES `category` (`id_category`);

--
-- Contraintes pour la table `is_in_purchase`
--
ALTER TABLE `is_in_purchase`
  ADD CONSTRAINT `is_in_purchase_ibfk_1` FOREIGN KEY (`id_movie`) REFERENCES `movie` (`id_movie`),
  ADD CONSTRAINT `is_in_purchase_ibfk_2` FOREIGN KEY (`id_purchase`) REFERENCES `purchase` (`id_purchase`);

--
-- Contraintes pour la table `play`
--
ALTER TABLE `play`
  ADD CONSTRAINT `play_ibfk_1` FOREIGN KEY (`id_movie`) REFERENCES `movie` (`id_movie`),
  ADD CONSTRAINT `play_ibfk_2` FOREIGN KEY (`id_actor`) REFERENCES `actor` (`id_actor`);

--
-- Contraintes pour la table `purchase`
--
ALTER TABLE `purchase`
  ADD CONSTRAINT `purchase_ibfk_1` FOREIGN KEY (`email`) REFERENCES `user` (`email`);

--
-- Contraintes pour la table `realise`
--
ALTER TABLE `realise`
  ADD CONSTRAINT `realise_ibfk_1` FOREIGN KEY (`id_movie`) REFERENCES `movie` (`id_movie`),
  ADD CONSTRAINT `realise_ibfk_2` FOREIGN KEY (`id_director`) REFERENCES `director` (`id_director`);

--
-- Contraintes pour la table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_address`) REFERENCES `address` (`id_address`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
