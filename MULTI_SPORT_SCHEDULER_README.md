# Multi-Sport Database Seeding & 2-Day Rolling Scheduler

## 1. Overview & Objectives

This specification defines the database architecture, seeding datasets, and automated scheduling engine for **200+ teams across 9 major sports**. The system continuously maintains a **rolling 2-day fixture schedule** into the future, ensuring users always see realistic, staged, and playable matches in the upcoming and live feeds.

### Key Functional Requirements
1. **Database Persistence**: Store all supplied teams with proper sports, leagues/divisions, team abbreviations, and visual branding colors.
2. **Rolling 2-Day Schedule**: Automatically generate fixtures for $D+1$ (tomorrow) and $D+2$ (day after tomorrow).
3. **Anti-Duplication Guarantee**:
   - **Zero team double-booking**: A team plays at most once per calendar day.
   - **Zero fixture repetition**: The same pairing ($A \text{ vs } B$ or $B \text{ vs } A$) cannot recur within the same day.
   - **Competition boundary preservation**: Teams are paired only within valid league/division boundaries.
4. **Deterministic Staged Scoring**: Each match is assigned a pre-planned outcome (home win, draw, or away win) with realistic scores and staged minute triggers tailored to each sport's actual scoring cadence.
5. **Dynamic Market Odds Generation**: In-play and pre-match markets (1X2 / Moneyline, Over/Under, Spreads/Handicaps) priced with realistic bookmaker margins ($4\% - 7\%$).

---

## 2. Complete Teams & Leagues Catalog

### 2.1 Ice Hockey (`ice-hockey`)
- **NHL Atlantic**: Boston Bruins (`BOS`), Toronto Maple Leafs (`TOR`), Montreal Canadiens (`MTL`), Florida Panthers (`FLA`), Tampa Bay Lightning (`TBL`), Detroit Red Wings (`DET`)
- **NHL Metropolitan**: New York Rangers (`NYR`), Pittsburgh Penguins (`PIT`), Washington Capitals (`WSH`), Carolina Hurricanes (`CAR`), New Jersey Devils (`NJD`), Philadelphia Flyers (`PHI`)
- **NHL Central**: Chicago Blackhawks (`CHI`), Colorado Avalanche (`COL`), Dallas Stars (`DAL`), St. Louis Blues (`STL`), Minnesota Wild (`MIN`), Winnipeg Jets (`WPG`)
- **NHL Pacific**: Edmonton Oilers (`EDM`), Vancouver Canucks (`VAN`), Calgary Flames (`CGY`), Vegas Golden Knights (`VGK`), Los Angeles Kings (`LAK`), Seattle Kraken (`SEA`)
- **KHL**: CSKA Moscow (`CSK`), SKA Saint Petersburg (`SKA`), Ak Bars Kazan (`AKB`), Metallurg Magnitogorsk (`MMG`), Dynamo Moscow (`DYN`), Salavat Yulaev Ufa (`SAL`)

### 2.2 Formula 1 (`formula-1`)
- **Current Teams (11)**: Mercedes (`MER`), Ferrari (`FER`), McLaren (`MCL`), Red Bull Racing (`RBR`), Aston Martin (`AMR`), Alpine (`ALP`), Williams (`WIL`), Racing Bulls (`RBF`), Audi (`AUD`), Haas (`HAS`), Cadillac (`CAD`)
- **Historic / Past Teams (19)**: Lotus (`LOT`), Brabham (`BRA`), Tyrrell (`TYR`), Benetton (`BEN`), Renault (`REN`), Brawn GP (`BGP`), Jordan (`JOR`), Minardi (`MIN`), Toro Rosso (`STR`), Sauber (`SAU`), BAR (`BAR`), Jaguar (`JAG`), Stewart (`STE`), Arrows (`ARR`), Ligier (`LIG`), March (`MAR`), Matra (`MAT`), Lola (`LOL`), Force India (`FOI`)
> *Format*: Head-to-head constructor race duels (e.g., Ferrari vs McLaren) or Grand Prix simulation.

### 2.3 Esports (`esports`)
- **League of Legends**: T1 (`T1`), Gen.G (`GEN`), G2 Esports (`G2`), Fnatic (`FNC`), Cloud9 (`C9`), Team Liquid (`TL`)
- **Counter-Strike**: Natus Vincere (`NAVI`), FaZe Clan (`FAZE`), Team Vitality (`VIT`), Team Spirit (`TS`), MOUZ (`MOUZ`), Astralis (`AST`)
- **Dota 2**: Team Falcons (`FLC`), OG (`OG`), Team Secret (`SEC`), Tundra Esports (`TUN`), Gaimin Gladiators (`GG`), BetBoom Team (`BB`)
- **Valorant**: Sentinels (`SEN`), Paper Rex (`PRX`), DRX (`DRX`), LOUD (`LOUD`), NRG (`NRG`), FunPlus Phoenix (`FPX`)
- **Multi-title Organizations**: 100 Thieves (`100T`), TSM (`TSM`), OpTic Gaming (`OPT`), Complexity (`COL`), Ninjas in Pyjamas (`NIP`), Evil Geniuses (`EG`)

### 2.4 Cricket (`cricket`)
- **Test Nations (12)**: India (`IND`), Australia (`AUS`), England (`ENG`), South Africa (`RSA`), New Zealand (`NZ`), Pakistan (`PAK`), Sri Lanka (`SL`), Bangladesh (`BAN`), West Indies (`WI`), Afghanistan (`AFG`), Zimbabwe (`ZIM`), Ireland (`IRE`)
- **Indian Premier League (IPL) (10)**: Mumbai Indians (`MI`), Chennai Super Kings (`CSK`), Kolkata Knight Riders (`KKR`), Royal Challengers Bengaluru (`RCB`), Rajasthan Royals (`RR`), Sunrisers Hyderabad (`SRH`), Delhi Capitals (`DC`), Punjab Kings (`PBKS`), Gujarat Titans (`GT`), Lucknow Super Giants (`LSG`)
- **Big Bash League (BBL) (8)**: Sydney Sixers (`SYS`), Melbourne Stars (`MLS`), Perth Scorchers (`PRS`), Brisbane Heat (`BRH`), Adelaide Strikers (`ADS`), Hobart Hurricanes (`HBH`), Sydney Thunder (`SYT`), Melbourne Renegades (`MLR`)

### 2.5 Rugby Union (`rugby`)
- **Six Nations**: England (`ENG`), France (`FRA`), Ireland (`IRE`), Scotland (`SCO`), Wales (`WAL`), Italy (`ITA`)
- **Rugby Championship**: New Zealand (`NZL`), South Africa (`RSA`), Australia (`AUS`), Argentina (`ARG`)
- **English Premiership**: Leicester Tigers (`LEI`), Saracens (`SAR`), Harlequins (`HAR`), Bath (`BAT`), Northampton Saints (`NOR`), Exeter Chiefs (`EXE`)
- **United Rugby Championship (URC)**: Leinster (`LEI`), Munster (`MUN`), Ulster (`ULS`), Glasgow Warriors (`GLA`), Stormers (`STO`), Bulls (`BUL`)
- **Top 14 (France)**: Toulouse (`TOU`), Racing 92 (`R92`), Toulon (`RCT`), La Rochelle (`LAR`)
- **Super Rugby**: Crusaders (`CRU`), Blues (`BLU`), Brumbies (`BRU`), Waratahs (`WAR`)

### 2.6 Baseball (`baseball` / MLB)
- **AL East**: New York Yankees (`NYY`), Boston Red Sox (`BOS`), Toronto Blue Jays (`TOR`), Baltimore Orioles (`BAL`), Tampa Bay Rays (`TB`)
- **AL Central**: Chicago White Sox (`CWS`), Cleveland Guardians (`CLE`), Detroit Tigers (`DET`), Kansas City Royals (`KC`), Minnesota Twins (`MIN`)
- **AL West**: Houston Astros (`HOU`), Los Angeles Angels (`LAA`), Oakland Athletics (`OAK`), Seattle Mariners (`SEA`), Texas Rangers (`TEX`)
- **NL East**: Atlanta Braves (`ATL`), Miami Marlins (`MIA`), New York Mets (`NYM`), Philadelphia Phillies (`PHI`), Washington Nationals (`WSH`)
- **NL Central**: Chicago Cubs (`CHC`), Cincinnati Reds (`CIN`), Milwaukee Brewers (`MIL`), Pittsburgh Pirates (`PIT`), St. Louis Cardinals (`STL`)
- **NL West**: Arizona Diamondbacks (`AZ`), Colorado Rockies (`COL`), Los Angeles Dodgers (`LAD`), San Diego Padres (`SD`), San Francisco Giants (`SF`)

### 2.7 Tennis (`tennis` / Davis Cup Nations)
- **Europe (14)**: Spain (`ESP`), Italy (`ITA`), France (`FRA`), Germany (`GER`), Great Britain (`GBR`), Serbia (`SRB`), Czechia (`CZE`), Switzerland (`SUI`), Croatia (`CRO`), Netherlands (`NED`), Belgium (`BEL`), Sweden (`SWE`), Poland (`POL`), Greece (`GRE`)
- **Americas (6)**: USA (`USA`), Canada (`CAN`), Argentina (`ARG`), Brazil (`BRA`), Chile (`CHI`), Colombia (`COL`)
- **Asia-Oceania (6)**: Australia (`AUS`), Japan (`JPN`), China (`CHN`), Kazakhstan (`KAZ`), India (`IND`), South Korea (`KOR`)
- **Africa & Middle East (4)**: South Africa (`RSA`), Morocco (`MAR`), Tunisia (`TUN`), Israel (`ISR`)

### 2.8 Volleyball (`volleyball`)
- **National Teams (12)**: Poland (`POL`), Italy (`ITA`), Brazil (`BRA`), USA (`USA`), France (`FRA`), Japan (`JPN`), Serbia (`SRB`), Slovenia (`SLO`), Argentina (`ARG`), Turkey (`TUR`), Netherlands (`NED`), Iran (`IRN`)
- **Italy SuperLega (6)**: Sir Susa Vim Perugia (`PER`), Cucine Lube Civitanova (`LUB`), Itas Trentino (`TRE`), Valsa Group Modena (`MOD`), Gas Sales Bluenergy Piacenza (`PIA`), Allianz Milano (`MIL`)
- **Poland PlusLiga (5)**: Jastrzębski Węgiel (`JAS`), ZAKSA Kędzierzyn-Koźle (`ZAK`), Projekt Warsaw (`WAR`), Asseco Resovia (`RES`), PGE Skra Bełchatów (`SKR`)
- **Turkey Women's (4)**: VakıfBank (`VAK`), Fenerbahçe (`FEN`), Eczacıbaşı (`ECZ`), Galatasaray (`GAL`)
- **Brazil Superliga (3)**: Sada Cruzeiro (`CRU`), Minas Tênis Clube (`MIN`), Praia Clube (`PRA`)

### 2.9 Basketball (`basketball` / NBA)
- **Atlantic**: Boston Celtics (`BOS`), Brooklyn Nets (`BKN`), New York Knicks (`NYK`), Philadelphia 76ers (`PHI`), Toronto Raptors (`TOR`)
- **Central**: Chicago Bulls (`CHI`), Cleveland Cavaliers (`CLE`), Detroit Pistons (`DET`), Indiana Pacers (`IND`), Milwaukee Bucks (`MIL`)
- **Southeast**: Atlanta Hawks (`ATL`), Charlotte Hornets (`CHA`), Miami Heat (`MIA`), Orlando Magic (`ORL`), Washington Wizards (`WAS`)
- **Northwest**: Denver Nuggets (`DEN`), Minnesota Timberwolves (`MIN`), Oklahoma City Thunder (`OKC`), Portland Trail Blazers (`POR`), Utah Jazz (`UTA`)
- **Pacific**: Golden State Warriors (`GSW`), Los Angeles Clippers (`LAC`), Los Angeles Lakers (`LAL`), Phoenix Suns (`PHX`), Sacramento Kings (`SAC`)
- **Southwest**: Dallas Mavericks (`DAL`), Houston Rockets (`HOU`), Memphis Grizzlies (`MEM`), New Orleans Pelicans (`NOP`), San Antonio Spurs (`SAS`)

---

## 3. Database Schema & Migration Strategy

### 3.1 Seeding Table Additions
The `teams` table is populated via an idempotent seed script:
```sql
INSERT INTO teams (sport_id, name, abbreviation, primary_color, text_color, source, is_active)
VALUES 
  (4, 'Boston Bruins', 'BOS', '#fcb514', '#111111', 'manual', 1),
  (4, 'Toronto Maple Leafs', 'TOR', '#00205b', '#ffffff', 'manual', 1),
  ...
ON DUPLICATE KEY UPDATE 
  abbreviation = VALUES(abbreviation),
  primary_color = VALUES(primary_color),
  text_color = VALUES(text_color);
```

### 3.2 League Resolution Strategy
Each group is mapped to a dedicated record in `leagues`:
- `NHL (Atlantic)`, `NHL (Metropolitan)`, `NHL (Central)`, `NHL (Pacific)`, `KHL`
- `Formula 1 (Constructors Championship)`, `Formula 1 (Classic GP)`
- `LoL Champions Cup`, `CS Major Pro League`, `Dota 2 Invitational`, `Valorant Champions Tour`
- `ICC Test Championship`, `Indian Premier League`, `Big Bash League`
- `Six Nations Championship`, `The Rugby Championship`, `English Premiership`, `United Rugby Championship`, `Top 14`, `Super Rugby`
- `MLB (AL East)`, `MLB (AL Central)`, `MLB (AL West)`, `MLB (NL East)`, `MLB (NL Central)`, `MLB (NL West)`
- `Davis Cup (Europe)`, `Davis Cup (Americas)`, `Davis Cup (Asia-Oceania)`, `Davis Cup (Africa-Middle East)`
- `FIVB Volleyball Nations League`, `SuperLega Credem Banca`, `PlusLiga Poland`, `Turkish Women Sultanlar Ligi`, `Superliga Brasileira`
- `NBA (Eastern Conference)`, `NBA (Western Conference)`

---

## 4. The 2-Day Rolling Scheduling Engine

### 4.1 Anti-Collision & Deduplication Rules

1. **Daily Team Participation Limit ($P_{\text{team}} \le 1$)**:
   $$\forall \text{team } T, \quad \sum_{\text{matches on date } D} \mathbb{I}(T = \text{home} \lor T = \text{away}) \le 1$$
   *Implementation*: Maintain an in-memory set `busyTeams[D]` per target date $D$. Once team $A$ is scheduled on date $D$, it is excluded from any further pairings on date $D$.

2. **Matchup Uniqueness ($Pair(A, B)$ on date $D$)**:
   $$\{(A, B), (B, A)\} \cap \text{ScheduledPairs}(D) = \emptyset$$
   *Implementation*: A lookup hash `H(min(A,B), max(A,B), D)` prevents identical rematches within the same day.

3. **Safe Fallback for Odd Team Counts**:
   When a division has an odd number of teams (e.g. 5 teams), one team receives a bye for that date, and the remaining 4 teams pair into 2 fixtures. The bye rotates fairly on the subsequent schedule cycle.

---

## 5. Sport-Specific Score & Odds Simulation Models

> [!NOTE]
> **Team Emblem Policy**: Team emblems are exclusively enabled for **Football** matches. All other 9 sports (Basketball, Baseball, Ice Hockey, Tennis, Volleyball, Rugby, Cricket, Esports, Formula 1) display clean typographic team names without emblems.

| Sport | Real-Time Duration | Typical Score Range | Draw Probability | Primary Markets |
| :--- | :---: | :---: | :---: | :--- |
| **Basketball** | 48 mins (4×12m) | $98-124$ points | None ($0\%$, OT rules) | Moneyline, Point Spread (-5.5), Total Points (O/U 218.5) |
| **Ice Hockey** | 60 mins (3×20m) | $2-5$ goals | Low ($12\% - 18\%$) | Match Winner (3-way / 2-way), Total Goals (O/U 5.5), Puck Line (-1.5) |
| **Rugby** | 80 mins (2×40m) | $18-35$ points | Low ($3\% - 6\%$) | Match Result, Over/Under 44.5, Handicap (-7.5) |
| **Football** | 90 mins (2×45m) | $1-4$ goals | Normal ($22\% - 28\%$) | Match Result (1X2), Over/Under 2.5, BTTS, Correct Score |
| **Formula 1** | 90 mins (GP) | $1-0$ (H2H Duel) | None ($0\%$) | Head-to-Head Duel Winner, Podium Finish, Fastest Lap |
| **Volleyball** | 105 mins (Best of 5) | $3-0, 3-1, 3-2$ sets | None ($0\%$) | Match Winner, Correct Sets, Total Match Points |
| **Tennis** | 120 mins (Best of 3) | $2-0, 2-1$ sets | None ($0\%$) | Match Winner, Set Betting, Total Games (O/U 22.5) |
| **Esports** | 120 mins (Best of 3) | $2-0, 2-1$ (Maps) | None in Bo3/Bo5 | Series Winner, Correct Map Score, Map 1 Winner |
| **Baseball** | 160 mins (9 Innings) | $3-8$ runs | None ($0\%$) | Moneyline, Run Line (-1.5), Total Runs (O/U 8.5) |
| **Cricket** | 180 mins (T20 3h) | $150-210$ runs (T20) | Rare ($1\%$) | Match Winner, Highest Opening Partnership, Total Match Runs |

### 5.1 Staged Fixed-Game Director Plan JSON
Each created match includes a `director_plan` stored in the database so that in-play progression is deterministic:
```json
{
  "outcome": "home",
  "target_home": 3,
  "target_away": 1,
  "total_goals": 4,
  "goals": [
    { "minute": 17, "team": "home", "triggered": false },
    { "minute": 38, "team": "away", "triggered": false },
    { "minute": 64, "team": "home", "triggered": false },
    { "minute": 83, "team": "home", "triggered": false }
  ]
}
```

---

## 6. Execution Pipeline

1. **Step 1: Database Seed Migration (`database/seed_multi_sport_teams.sql`)**
   - Creates missing leagues for all divisions.
   - Inserts all 200+ teams with official abbreviations and hex colors.
2. **Step 2: Backend Scheduler Worker (`api/scheduler.php` or CLI script)**
   - Calculates target dates $D+1$ and $D+2$.
   - Executes deduplicated random pairings.
   - Generates odds and staged timelines.
   - Commits records atomically via MySQL transactions.
3. **Step 3: Admin Dashboard Integration**
   - Add a manual **"Generate 2-Day Multi-Sport Fixtures"** button in Admin Dashboard -> Schedule View.
   - Automated cron / heartbeat invocation to replenish upcoming matches automatically.

