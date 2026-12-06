<?php

namespace App\Http\Traits {

    use Illuminate\Support\Collection;
    use Carbon\Carbon;

    trait ReturnsYearlyData
    {
        /**
         * Get `per year` data for a model based on a specified database
         * column for that model
         *
         * @param string $field
         * @param string $model
         *
         * @return Collection
         */
        public function yearlyData(string $field, string $model): Collection
        {
            $data = $model::query()
                ->whereBetween($field, [
                    Carbon::now()->startOfYear(),
                    Carbon::now()->endOfYear(),
                ])
                ->get([$field])
                ->groupBy(
                    fn ($model) => Carbon::parse($model->getRawOriginal($field))->format('n')
                );

            $collection = collect();

            for ($month = 1; $month <= 12; $month++) {
                $collection->push([
                    'month' => Carbon::create(Carbon::now()->year, $month, 1)->format('F'),
                    'total' => $data->get((string) $month, collect())->count(),
                ]);
            }

            return $collection;
        }
    }
}
