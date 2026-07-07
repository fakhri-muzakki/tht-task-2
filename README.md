# Hidden Item Game (CLI PHP)

A simple command-line game built with native PHP where the player must find a hidden item by following a predefined movement pattern.

## Requirements

- PHP 8.1 or newer (recommended)

## How to Run

```bash
php index.php
```

## Game Rules

The game uses the following map:

```text
########
#......#
#.###..#
#...#.##
#X#....#
########
```

### Symbols

| Symbol | Description                                        |
| ------ | -------------------------------------------------- |
| `#`    | Obstacle (cannot be crossed)                       |
| `.`    | Walkable path                                      |
| `X`    | Player's starting position                         |
| `$`    | Hidden item (displayed only when the player loses) |

## Gameplay

The player starts at the `X` position.

The program asks for three movement inputs:

1. Up (A steps)
2. Right (B steps)
3. Down (C steps)

The player **must** move in this exact order:

```
Up
↓
Right
↓
Down
```

If the player attempts to:

- move outside the map, or
- move into an obstacle (`#`),

the movement is considered invalid and the player loses.

## Win Condition

The player wins if the final position matches the hidden item's location.

Example output:

```text
🎉 You Win! Item ditemukan.
```

## Lose Condition

The player loses if:

- the movement is invalid, or
- the final position is not the hidden item's location.

When the player loses, the hidden item's location is revealed.

Example:

```text
########
#......#
#.###..#
#...#.##
#X#..$.#
########
```

## Example

Input

```text
Up (A): 3
Right (B): 4
Down (C): 3
```

Output

```text
🎉 You Win! Item ditemukan.
```
