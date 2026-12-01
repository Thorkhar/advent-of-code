library(dplyr) |> suppressPackageStartupMessages()

setwd("./day-one")

input <- tibble(
  id = readLines("input.txt") |>
    as.integer()
)

occurences_per_id <- input |>
  group_by(id) |>
  summarise(count = n(), .groups = "drop")

print("The product of the most occuring IDs is:")
most_occuring_ids <- occurences_per_id |>
  arrange(desc(count)) |>
  slice_head(n = 3) |>
  pull(id) |>
  prod() |>
  print()

print("The product of the least occuring IDs is:")
least_occuring_ids <- occurences_per_id |>
  arrange(count) |>
  slice_head(n = 3) |>
  pull(id) |>
  prod() |>
  print()
