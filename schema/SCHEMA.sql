DROP DATABASE IF EXISTS popcode; -- to be removed once the final database is set

CREATE DATABASE IF NOT EXISTS popcode
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE popcode;
SET NAMES utf8mb4;

-- I had to search online to improve the creation thingy (I have an obsession with precision)

CREATE TABLE IF NOT EXISTS utilisateur (
    uuid            VARCHAR(36) UNIQUE PRIMARY KEY NOT NULL,
    pseudo          VARCHAR(20) UNIQUE NOT NULL,
    mot_de_passe    VARCHAR(255) NOT NULL,
    date_creation   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP -- sets to the current timestamp on creation
);

CREATE TABLE IF NOT EXISTS administrateur (
    uuid            VARCHAR(36) UNIQUE PRIMARY KEY NOT NULL,
    pseudo          VARCHAR(20) UNIQUE NOT NULL,
    email           VARCHAR(191) UNIQUE NOT NULL,
    mot_de_passe    VARCHAR(255) NOT NULL,
    date_creation   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP -- sets to the current timestamp on creation
);

CREATE TABLE IF NOT EXISTS langage (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    nom               VARCHAR(50) UNIQUE NOT NULL,
    libelle           VARCHAR(20) NOT NULL,
    description       TEXT NOT NULL DEFAULT '',
    logo              VARCHAR(255) NOT NULL DEFAULT '',
    points            SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    actif             BOOLEAN NOT NULL DEFAULT TRUE,
    date_creation     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, -- sets to the current timestamp on creation
    date_modification TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP -- sets to the current timestamp on creation & anytime anyting in the row is updated
);

CREATE TABLE IF NOT EXISTS partie (
    uuid            VARCHAR(36) UNIQUE PRIMARY KEY NOT NULL,
    id_utilisateur  VARCHAR(36) NULL,
    points          TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nb_erreurs      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nb_erreurs_max  TINYINT UNSIGNED NOT NULL DEFAULT 3,
    won             BOOLEAN NULL DEFAULT NULL,
    date_debut      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, -- sets to the current timestamp on creation
    date_fin        TIMESTAMP NULL DEFAULT NULL, -- null by default
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(uuid)
);

CREATE TABLE IF NOT EXISTS alternative (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    valeur      VARCHAR(50) UNIQUE NOT NULL,
    id_langage  INT NOT NULL,
    FOREIGN KEY (id_langage) REFERENCES langage(id) ON DELETE CASCADE -- if langage go bye bye, alternative go bye bye too
);

CREATE TABLE IF NOT EXISTS date_trouves (
    date        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_langage  INT NOT NULL,
    id_partie   VARCHAR(36) NOT NULL,
    PRIMARY KEY (id_partie, id_langage),
    FOREIGN KEY (id_langage) REFERENCES langage(id),
    FOREIGN KEY (id_partie) REFERENCES partie(uuid) ON DELETE CASCADE -- if partie go bye bye, date trouves go bye bye too
);

CREATE TABLE IF NOT EXISTS config (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(50) UNIQUE NOT NULL,
    valeur      JSON NOT NULL
);

CREATE TABLE IF NOT EXISTS log (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    date                TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_administrateur   VARCHAR(36) NOT NULL,
    action              TEXT,
    FOREIGN KEY (id_administrateur) REFERENCES administrateur(uuid)
);

-- also, ts wasn't made by ai, I wrote allat + the comments myself lmao

-- shared account for guests, so they can play without having to create an account while the server is still able to communicate
-- might become an unused feature if the frontend just doesn't give a fuck
-- I could've also put it to null, but I thought about that too late
INSERT INTO utilisateur (uuid, pseudo, mot_de_passe) VALUES(
    '00000000-0000-0000-0000-000000000000',
    'Guest',
    ''
);

INSERT INTO config (nom, valeur) VALUES(
    'vies_max',
    '3' -- it needs to be put between singular quotes for it to be recognised as a JSON numner for some reason, go figure why
);

-- Insert 27 languages in the base.

INSERT INTO langage (nom, description, logo) VALUES
('Assembly', 'Low-level language closely tied to machine code, giving direct control over CPU registers and memory. Used for critical performance optimization, device drivers, embedded systems, and binary analysis.', '../public/assets/languages/assembly.png'),
('Bash', 'Command-line scripting language (shown here with a terminal icon) used to automate system tasks, manage files, and run programs across Unix, Linux, and macOS environments.', '../public/assets/languages/bash.png'),
('C', 'Classic compiled, imperative, and procedural language known for high speed, portability, and direct memory access. Widely used in operating systems, low-level engines, and embedded firmware.', '../public/assets/languages/c.png'),
('C++', 'Extension of C that adds object-oriented and generic programming alongside high-level abstractions without sacrificing performance. Commonly used in game engines, desktop applications, finance, and real-time systems.', '../public/assets/languages/c++.png'),
('Clojure', 'Modern functional Lisp dialect centered on immutable data, running primarily on the JVM (and on JavaScript via ClojureScript). Valued for concurrency handling and interactive development.', '../public/assets/languages/clojure.png'),
('C#', 'Modern object-oriented, multi-paradigm language developed by Microsoft for the .NET ecosystem. Widely used for web applications (ASP.NET), Windows/cross-platform software, and Unity game development.', '../public/assets/languages/csharp.png'),
('CSS3', 'Stylesheet language (rather than a general-purpose programming language, though often grouped in such lists) used to control layout, colors, animations, and visual presentation of web pages.', '../public/assets/languages/css.png'),
('Dart', 'Object-oriented language developed by Google that compiles to native code and JavaScript. Best known as the language behind the Flutter framework for mobile, web, and desktop apps.', '../public/assets/languages/dart.png'),
('Elixir', 'Concurrent, functional language running on the Erlang BEAM virtual machine. Known for fault tolerance, high availability, and scalability, notably with the Phoenix web framework.', '../public/assets/languages/elixir.png'),
('Go', 'Compiled, simple, and statically typed language created at Google with built-in concurrency via goroutines. Popular for microservices, APIs, DevOps tooling, and cloud infrastructure.', '../public/assets/languages/go.png'),
('HTML5', 'Standard markup language of the web (often included alongside CSS and JavaScript in web language sets) used to structure content for web pages and applications.', '../public/assets/languages/html.png'),
('Java', 'Strongly typed, object-oriented, cross-platform language running on the JVM ("write once, run anywhere"). Heavily used in enterprise backends, large-scale systems, and Android development.', '../public/assets/languages/java.png'),
('JavaScript', 'Core scripting language of web browsers, also widely used on the server (Node.js, Deno, Bun) and for building cross-platform mobile and desktop applications.', '../public/assets/languages/javascript.png'),
('Kotlin', 'Modern, concise, statically typed language created by JetBrains with full Java interoperability. Official preferred language for Android development, also used on the server and across platforms.', '../public/assets/languages/kotlin.png'),
('Objective-C', 'Object-oriented language combining C with Smalltalk-style messaging, historically used to build macOS and iOS applications prior to Swift.', '../public/assets/languages/objective-c.png'),
('PHP', 'Server-side scripting language designed primarily for dynamic web development. Powers a large share of the web, including platforms like WordPress and frameworks like Laravel.', '../public/assets/languages/php.png'),
('PowerShell', 'Object-oriented scripting language and administrative shell developed by Microsoft (now cross-platform), widely used for system automation, Windows administration, and cloud management.', '../public/assets/languages/powershell.png'),
('Python', 'Interpreted, versatile, high-readability language known for rapid development and a vast ecosystem. Widely used in data science, artificial intelligence, automation, scripting, and web backends.', '../public/assets/languages/python.png'),
('R', 'Language and environment specialized in statistical computing, data analysis, and scientific visualization, widely used in academic research, biostatistics, and analytics.', '../public/assets/languages/r.png'),
('Ruby', 'Dynamic, interpreted, object-oriented language focused on developer productivity and clean syntax. Famous for the Ruby on Rails web framework.', '../public/assets/languages/ruby.png'),
('Rust', 'Compiled systems language focused on high performance and memory safety without a garbage collector, enforced through ownership and borrowing rules. Used in systems programming, WebAssembly, CLI tools, and critical services.', '../public/assets/languages/rust.png'),
('Scala', 'JVM language blending object-oriented and functional programming with a strong static type system. Frequently used in big data processing (such as Apache Spark) and distributed systems.', '../public/assets/languages/scala.png'),
('SQL', 'Declarative standard language used to query, manipulate, and manage data in relational databases such as PostgreSQL, MySQL, SQLite, and SQL Server.', '../public/assets/languages/sql.png'),
('Swift', 'Modern, fast, safety-focused language created by Apple for developing applications across iOS, iPadOS, macOS, watchOS, and tvOS.', '../public/assets/languages/swift.png'),
('TypeScript', 'Typed superset of JavaScript that adds optional static types and tooling support, compiling down to standard JavaScript. Widely adopted to scale and maintain medium-to-large web codebases.', '../public/assets/languages/typescript.png'),
('Visual Basic for Applications', 'Event-driven implementation of Visual Basic embedded within Microsoft Office applications (especially Excel), used to automate workflows, write macros, and build internal tools.', '../public/assets/languages/vba.png'),
('WebAssembly', 'Low-level binary instruction format designed for near-native execution speed in web browsers (and standalone runtimes), enabling languages like C, C++, Rust, and Go to run on the web.', '../public/assets/languages/webassembly.png');

INSERT INTO alternative (valeur, id_langage) VALUES 
('ASM', '1'),
('Shell', '2'),
('JS', '13'),
('obj-c', '15'),
('>_', '17'),
('TS', '25'),
('VBA', '26'),
('WA', '27')
