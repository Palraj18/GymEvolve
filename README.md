# GymEvolve

GymEvolve includes workout choices, diet plan examples, a calculator, and a product catalog with a browser-local cart. This guide covers the static HTML demo.

## Preview on your machine

From the repository root, run one command with Python 3:

- Windows: `py -m http.server 8000 --bind 127.0.0.1`
- macOS or Linux: `python3 -m http.server 8000 --bind 127.0.0.1`

Open [the dashboard](http://127.0.0.1:8000/dashboard.html). Stop the server with Ctrl+C when finished.

Keep the server bound to your own computer. Python's file server serves PHP as files and cannot run the PHP backend. Skip login and registration during this preview and use no real credentials.

## Try the demo

| Page | What to check |
| --- | --- |
| [Workouts](workout/workout.html) | Use Tab and Enter to open either equipment option. |
| [Diet plans](diet/plan.html) | Choose a level and check its plan page. |
| [Calculator](health_calculator.html) | Check that zero height prevents submission. |
| [Analytics](analytics.html) | Confirm the sample figures appear. These are fixed examples. |
| [Products](products.html) and [cart](cart.html) | Add two $20 yoga mats to an empty cart. Expect two items and $40.00. Remove the last item and check both totals return to zero. |

The cart uses local storage. Keep the same browser profile, host and port when navigating between pages. A private window is useful for starting with an empty cart. Checkout is a demonstration and does not process payments.
